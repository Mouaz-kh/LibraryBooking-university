<?php

namespace App\Services;

use DomainException;
use Illuminate\Http\Client\PendingRequest;
use Illuminate\Http\Client\Response;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Support\Facades\Http;
use Illuminate\Validation\ValidationException;

/**
 * The only data layer of the dashboard: every call goes to the backend API
 * (makktabti_Backend, routes/api.php). Controllers and views only see the
 * simple arrays returned here, never the raw API responses.
 */
class LibraryService
{
    public const ORDER_STATUSES = ['preparing', 'sent', 'received'];

    public const PAYMENT_STATUSES = ['unpaid', 'paid'];

    private ?array $notificationsCache = null;

    // ---------- Auth ----------

    /**
     * Logs in with the backend and returns [user, token],
     * or null when the credentials are wrong or the user is not the library owner.
     */
    public function login(string $phone, string $password): ?array
    {
        $response = $this->api(withToken: false)->post('auth/login', compact('phone', 'password'));

        if ($response->failed()) {
            return null;
        }

        $user = $response->json('data.user');
        $token = $response->json('data.token');

        if (($user['role'] ?? null) !== 'admin') {
            // borrowers can't use the dashboard: drop the token we just got
            $this->api(token: $token)->post('auth/logout');

            return null;
        }

        return [$user, $token];
    }

    public function logout(): void
    {
        $this->api()->post('auth/logout');
    }

    // ---------- Books & categories ----------

    /** @return array<int, array{id: int, name: string, icon: ?string}> */
    public function categories(): array
    {
        return array_map(fn ($c) => [
            'id' => $c['id'],
            'name' => $c['name'],
            'icon' => $c['icon'] ?? null,
        ], $this->get('categories'));
    }

    /** Search by title, author or category name, and/or filter by category id. */
    public function books(?string $search = null, ?int $categoryId = null): array
    {
        $books = $this->get('books', array_filter([
            'search' => $search,
            'category_id' => $categoryId,
        ]));

        return array_map(fn ($b) => [
            'id' => $b['id'],
            'title' => $b['title'],
            'author' => $b['author'],
            'description' => $b['description'] ?? '',
            'category' => $b['category']['name'] ?? '—',
            'category_icon' => $b['category']['icon'] ?? null,
            'price' => $b['price'],
            'quantity' => $b['available_quantity'],
            'cover_image' => $b['cover_image'],
        ], $books);
    }

    /** $data uses the backend field names (title_ar, title_en, author_ar, ...). */
    public function addBook(array $data): void
    {
        $this->request('post', 'books', $data);
    }

    // ---------- Orders ----------

    public function orders(?string $status = null): array
    {
        $orders = $this->get('orders', array_filter(['status' => $status]));

        return array_map(fn ($o) => [
            'id' => $o['id'],
            'borrower_name' => $o['user']['name'] ?? '—',
            'borrower_phone' => $o['user']['phone'] ?? '',
            'address' => $o['delivery_address'] ?? '',
            'payment_method' => $o['payment_method'] ?? null,
            'order_date' => $o['created_at'],
            'status' => $o['status'],
            'payment_status' => $o['payment_status'],
            'total' => $o['total_price'],
            'items' => array_map(fn ($i) => [
                'book_id' => $i['book_id'],
                'title' => $i['book']['title'] ?? '—',
                'price' => $i['unit_price'],
                'quantity' => $i['quantity'],
                'return_date' => $i['return_date'],
            ], $o['items'] ?? []),
        ], $orders);
    }

    /** The backend deducts the book quantities when the status becomes "sent". */
    public function updateOrderStatus(int $orderId, string $status): void
    {
        $this->request('patch', "orders/{$orderId}/status", ['status' => $status]);
    }

    public function updatePaymentStatus(int $orderId, string $paymentStatus): void
    {
        $this->request('patch', "orders/{$orderId}/payment-status", ['payment_status' => $paymentStatus]);
    }

    // ---------- Notifications ----------

    public function notifications(): array
    {
        return array_map(fn ($n) => [
            'id' => $n['id'],
            'title' => $n['title'],
            'body' => $n['body'],
            'order_id' => $n['data']['order_id'] ?? null,
            'read' => $n['is_read'],
            'created_at' => $n['created_at'],
        ], $this->notificationsResponse()['data'] ?? []);
    }

    public function unreadCount(): int
    {
        return (int) ($this->notificationsResponse()['unread_count'] ?? 0);
    }

    public function markAllRead(array $notifications): void
    {
        foreach ($notifications as $n) {
            if (! $n['read']) {
                $this->request('patch', "notifications/{$n['id']}/read");
            }
        }
        $this->notificationsCache = null; // so the badge shows the new count
    }

    // ---------- Reports ----------

    /** Borrowed books and orders between two dates (Y-m-d, inclusive). */
    public function report(string $from, string $to): array
    {
        $json = $this->request('get', 'reports/borrowing-stats', ['from_date' => $from, 'to_date' => $to])->json();
        $summary = $json['report_1_summary'];
        $titleField = app()->getLocale() === 'en' ? 'title_en' : 'title_ar';

        return [
            'orders_count' => $summary['total_orders'],
            'books_count' => $summary['total_books_borrowed'],
            'paid_total' => $summary['total_paid_amount'],
            'by_status' => $summary['orders_by_status'],
            'top_books' => array_map(fn ($row) => [
                'title' => $row['book'][$titleField] ?? '—',
                'count' => (int) $row['total_borrowed'],
            ], $json['report_2_top_borrowed_books']),
        ];
    }

    // ---------- HTTP helpers ----------

    private function api(bool $withToken = true, ?string $token = null): PendingRequest
    {
        $request = Http::baseUrl(config('services.backend.url'))
            ->acceptJson()
            ->timeout(10)
            ->withHeaders(['Accept-Language' => app()->getLocale()]);

        $token ??= $withToken ? session('token') : null;

        return $token ? $request->withToken($token) : $request;
    }

    /** GET and return the "data" part of the response. */
    private function get(string $url, array $query = []): array
    {
        return $this->request('get', $url, $query)->json('data') ?? [];
    }


    /**
     * Sends the request and turns API errors into normal Laravel behaviour:
     * 401 → back to login, 422 → form validation errors, others → DomainException.
     */
    private function request(string $method, string $url, array $data = []): Response
    {
        $response = $this->api()->{$method}($url, $data);

        if ($response->status() === 401) {
            session()->forget(['admin', 'token']);
            throw new HttpResponseException(redirect()->route('login'));
        }

        if ($response->status() === 422 && $response->json('errors')) {
            throw ValidationException::withMessages($response->json('errors'));
        }

        if ($response->failed()) {
            throw new DomainException($response->json('message') ?: __('The server returned an error (:code).', ['code' => $response->status()]));
        }

        return $response;
    }

    /** The layout badge and the notifications page share one request. */
    private function notificationsResponse(): array
    {
        return $this->notificationsCache ??= $this->request('get', 'notifications')->json();
    }
}
