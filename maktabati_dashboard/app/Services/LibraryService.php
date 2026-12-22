<?php

namespace App\Services;

use Carbon\Carbon;
use DomainException;

/**
 * The only data layer of the dashboard.
 *
 * Today: keeps the mock data in the session (so changes survive page reloads).
 * Later: replace each method body with an Http:: call to the backend API.
 * Controllers and views must not change when that happens, so keep the
 * method signatures and the array shapes stable.
 */
class LibraryService
{
    private const KEY = 'mock_library';

    public const ORDER_STATUSES = ['preparing', 'sent', 'received'];

    public const PAYMENT_STATUSES = ['unpaid', 'paid'];

    // ---------- Books ----------

    public function categories(): array
    {
        $cats = array_unique(array_column($this->state()['books'], 'category'));
        sort($cats);

        return array_values($cats);
    }

    /** Search by title or author, and/or filter by category. */
    public function books(?string $search = null, ?string $category = null): array
    {
        $search = mb_strtolower(trim((string) $search));

        return array_values(array_filter($this->state()['books'], function ($b) use ($search, $category) {
            $matchesSearch = $search === ''
                || str_contains(mb_strtolower($b['title']), $search)
                || str_contains(mb_strtolower($b['author']), $search)
                || str_contains(mb_strtolower($b['category']), $search);

            return $matchesSearch && (! $category || $b['category'] === $category);
        }));
    }

    public function addBook(array $data): array
    {
        $state = $this->state();
        $book = [
            'id' => $state['next_book_id']++,
            'title' => $data['title'],
            'author' => $data['author'],
            'category' => $data['category'],
            'price' => (int) $data['price'],
            'quantity' => (int) $data['quantity'],
            'rating' => 0,
            'description' => $data['description'] ?? '',
        ];
        $state['books'][] = $book;
        $this->save($state);

        return $book;
    }

    // ---------- Orders ----------

    public function orders(?string $status = null): array
    {
        $orders = $this->state()['orders'];
        if ($status) {
            $orders = array_filter($orders, fn ($o) => $o['status'] === $status);
        }
        usort($orders, fn ($a, $b) => strcmp($b['order_date'], $a['order_date']));

        return array_values($orders);
    }

    /**
     * Change the order status. Moving an order to "sent" deducts the
     * quantities of its books from the stock automatically (once).
     *
     * @throws DomainException when the stock is not enough
     */
    public function updateOrderStatus(int $orderId, string $status): void
    {
        $state = $this->state();
        $index = $this->orderIndex($state, $orderId);
        $order = $state['orders'][$index];

        if ($status === 'sent' && ! $order['stock_deducted']) {
            foreach ($order['items'] as $item) {
                $bi = array_search($item['book_id'], array_column($state['books'], 'id'));
                if ($bi === false || $state['books'][$bi]['quantity'] < $item['quantity']) {
                    throw new DomainException(__('Not enough stock for: :book', ['book' => $item['title']]));
                }
            }
            foreach ($order['items'] as $item) {
                $bi = array_search($item['book_id'], array_column($state['books'], 'id'));
                $state['books'][$bi]['quantity'] -= $item['quantity'];
            }
            $state['orders'][$index]['stock_deducted'] = true;
        }

        $state['orders'][$index]['status'] = $status;
        $this->save($state);
    }

    public function updatePaymentStatus(int $orderId, string $paymentStatus): void
    {
        $state = $this->state();
        $state['orders'][$this->orderIndex($state, $orderId)]['payment_status'] = $paymentStatus;
        $this->save($state);
    }

    public static function orderTotal(array $order): int
    {
        return array_sum(array_map(fn ($i) => $i['price'] * $i['quantity'], $order['items']));
    }

    // ---------- Notifications ----------

    public function notifications(): array
    {
        $list = $this->state()['notifications'];
        usort($list, fn ($a, $b) => strcmp($b['created_at'], $a['created_at']));

        return $list;
    }

    public function unreadCount(): int
    {
        return count(array_filter($this->state()['notifications'], fn ($n) => ! $n['read']));
    }

    public function markAllRead(): void
    {
        $state = $this->state();
        foreach ($state['notifications'] as &$n) {
            $n['read'] = true;
        }
        $this->save($state);
    }

    /**
     * Mock only: pretend a borrower sent a new order from the mobile app.
     * Remove when the backend sends real notifications.
     */
    public function simulateNewOrder(): void
    {
        $state = $this->state();
        $book = $state['books'][array_rand($state['books'])];
        $id = $state['next_order_id']++;

        $state['orders'][] = [
            'id' => $id,
            'borrower_name' => 'مستخدم تجريبي',
            'borrower_phone' => '0999000111',
            'address' => 'دمشق',
            'order_date' => now()->toDateTimeString(),
            'status' => 'preparing',
            'payment_status' => 'unpaid',
            'stock_deducted' => false,
            'items' => [[
                'book_id' => $book['id'],
                'title' => $book['title'],
                'price' => $book['price'],
                'quantity' => 1,
                'return_date' => now()->addDays(7)->toDateString(),
            ]],
        ];
        $state['notifications'][] = [
            'id' => count($state['notifications']) + 1,
            'order_id' => $id,
            'borrower_name' => 'مستخدم تجريبي',
            'created_at' => now()->toDateTimeString(),
            'read' => false,
        ];
        $this->save($state);
    }

    // ---------- Reports ----------

    /** Borrowed books and orders between two dates (inclusive). */
    public function report(Carbon $from, Carbon $to): array
    {
        $from = $from->copy()->startOfDay();
        $to = $to->copy()->endOfDay();

        $orders = array_values(array_filter(
            $this->orders(),
            fn ($o) => Carbon::parse($o['order_date'])->between($from, $to)
        ));

        $byStatus = array_fill_keys(self::ORDER_STATUSES, 0);
        $books = [];
        $paid = $unpaid = 0;

        foreach ($orders as $o) {
            $byStatus[$o['status']]++;
            $total = self::orderTotal($o);
            $o['payment_status'] === 'paid' ? $paid += $total : $unpaid += $total;

            foreach ($o['items'] as $i) {
                $books[$i['title']] = ($books[$i['title']] ?? 0) + $i['quantity'];
            }
        }
        arsort($books);

        return [
            'orders' => $orders,
            'orders_count' => count($orders),
            'books_count' => array_sum($books),
            'by_status' => $byStatus,
            'top_books' => $books,
            'paid_total' => $paid,
            'unpaid_total' => $unpaid,
        ];
    }

    // ---------- Mock storage helpers ----------

    public function reset(): void
    {
        session()->forget(self::KEY);
    }

    private function state(): array
    {
        if (! session()->has(self::KEY)) {
            session()->put(self::KEY, MockData::initial());
        }

        return session(self::KEY);
    }

    private function save(array $state): void
    {
        session()->put(self::KEY, $state);
    }

    private function orderIndex(array $state, int $orderId): int
    {
        $index = array_search($orderId, array_column($state['orders'], 'id'));
        abort_if($index === false, 404);

        return $index;
    }
}
