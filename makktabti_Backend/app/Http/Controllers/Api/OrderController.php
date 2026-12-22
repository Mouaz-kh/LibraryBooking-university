<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\StoreOrderRequest;
use App\Http\Requests\Api\UpdateOrderStatusRequest;
use App\Http\Requests\Api\UpdatePaymentStatusRequest;
use App\Http\Resources\OrderResource;
use App\Models\Book;
use App\Models\Order;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $user = $request->user();
        $query = Order::with(['user', 'items.book.category']);

        if (!$user->isAdmin()) {
            $query->where('user_id', $user->id);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('payment_status')) {
            $query->where('payment_status', $request->payment_status);
        }

        $orders = $query->latest()->get();

        return response()->json([
            'status' => true,
            'data' => OrderResource::collection($orders),
        ]);
    }

    public function store(StoreOrderRequest $request): JsonResponse
    {
        try {
            $order = DB::transaction(function () use ($request) {
                $totalPrice = 0;
                $orderItemsData = [];

                foreach ($request->items as $item) {
                    $book = Book::lockForUpdate()->findOrFail($item['book_id']);

                    if ($book->available_quantity < $item['quantity']) {
                        throw new \Exception("الكمية المطلوبة من كتاب ({$book->title_ar}) غير متوفرة حالياً. المتوفر: {$book->available_quantity}");
                    }

                    $subtotal = $book->price * $item['quantity'];
                    $totalPrice += $subtotal;

                    $orderItemsData[] = [
                        'book_id' => $book->id,
                        'quantity' => $item['quantity'],
                        'unit_price' => $book->price,
                        'return_date' => $item['return_date'],
                    ];
                }

                // الدفع من المحفظة: يُخصم المبلغ فوراً ويصبح الطلب مدفوعاً
                $payFromWallet = $request->payment_method === 'wallet';
                if ($payFromWallet) {
                    $user = User::lockForUpdate()->findOrFail($request->user()->id);
                    if ($user->wallet_balance < $totalPrice) {
                        throw new \Exception('رصيد المحفظة غير كافٍ لإتمام الدفع');
                    }
                    $user->wallet_balance -= $totalPrice;
                    $user->save();
                }

                $order = Order::create([
                    'user_id' => $request->user()->id,
                    'delivery_address' => $request->delivery_address,
                    'latitude' => $request->latitude,
                    'longitude' => $request->longitude,
                    'payment_method' => $request->payment_method,
                    'payment_details' => $request->payment_details,
                    'payment_status' => $payFromWallet ? 'paid' : 'unpaid',
                    'status' => 'preparing',
                    'total_price' => $totalPrice,
                    'notes' => $request->notes,
                ]);

                $order->items()->createMany($orderItemsData);

                if ($payFromWallet) {
                    $user->walletTransactions()->create([
                        'order_id' => $order->id,
                        'type' => 'payment',
                        'amount' => $totalPrice,
                        'note' => "دفع طلب الاستعارة #{$order->id}",
                    ]);
                }

                return $order->load(['user', 'items.book.category']);
            });

            return response()->json([
                'status' => true,
                'message' => 'تم إرسال طلب الاستعارة بنجاح',
                'data' => new OrderResource($order),
            ], 201);
        } catch (\Exception $e) {
            return response()->json([
                'status' => false,
                'message' => $e->getMessage(),
            ], 422);
        }
    }

    public function show(Request $request, Order $order): JsonResponse
    {
        $user = $request->user();

        if (!$user->isAdmin() && $order->user_id !== $user->id) {
            return response()->json(['status' => false, 'message' => 'غير مصرح لك بعرض هذا الطلب'], 403);
        }

        $order->load(['user', 'items.book.category']);

        return response()->json([
            'status' => true,
            'data' => new OrderResource($order),
        ]);
    }

    public function updateStatus(UpdateOrderStatusRequest $request, Order $order): JsonResponse
    {
        $user = $request->user();

        // المستعير يمكنه فقط تأكيد الاستلام (received) لطلبه الخاص
        if (!$user->isAdmin()) {
            if ($order->user_id !== $user->id) {
                return response()->json(['status' => false, 'message' => 'غير مصرح لك بتعديل هذا الطلب'], 403);
            }
            if ($request->status !== 'received') {
                return response()->json(['status' => false, 'message' => 'يمكنك فقط تأكيد استلام الطلب'], 403);
            }
        }

        // OrderObserver سيتكفل بخصم الكميات تلقائياً عند التغيير إلى sent
        $order->update(['status' => $request->status]);
        $order->load(['user', 'items.book.category']);

        return response()->json([
            'status' => true,
            'message' => 'تم تحديث حالة الطلب بنجاح',
            'data' => new OrderResource($order),
        ]);
    }

    public function updatePaymentStatus(UpdatePaymentStatusRequest $request, Order $order): JsonResponse
    {
        $order->update(['payment_status' => $request->payment_status]);
        $order->load(['user', 'items.book.category']);

        return response()->json([
            'status' => true,
            'message' => 'تم تحديث حالة الدفع بنجاح',
            'data' => new OrderResource($order),
        ]);
    }
}