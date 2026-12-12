<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    public function borrowingStats(Request $request): JsonResponse
    {
        $request->validate([
            'from_date' => ['nullable', 'date'],
            'to_date' => ['nullable', 'date', 'after_or_equal:from_date'],
        ]);

        $user = $request->user();
        $fromDate = $request->input('from_date', now()->subMonth()->toDateString());
        $toDate = $request->input('to_date', now()->toDateString());

        $ordersQuery = Order::whereBetween(DB::raw('DATE(created_at)'), [$fromDate, $toDate]);

        if (!$user->isAdmin()) {
            $ordersQuery->where('user_id', $user->id);
        }

        // التقرير 1: إحصائيات الطلبيات وعدد الكتب المستعارة خلال الفترة المحددة
        $totalOrders = (clone $ordersQuery)->count();
        $ordersByStatus = [
            'preparing' => (clone $ordersQuery)->where('status', 'preparing')->count(),
            'sent' => (clone $ordersQuery)->where('status', 'sent')->count(),
            'received' => (clone $ordersQuery)->where('status', 'received')->count(),
        ];

        $totalBooksBorrowed = OrderItem::whereIn('order_id', (clone $ordersQuery)->pluck('id'))->sum('quantity');
        $totalRevenue = (clone $ordersQuery)->where('payment_status', 'paid')->sum('total_price');

        // التقرير 2: أكثر الكتب استعارة خلال نفس الفترة الزمنية
        $topBooks = OrderItem::select('book_id', DB::raw('SUM(quantity) as total_borrowed'))
            ->whereIn('order_id', (clone $ordersQuery)->pluck('id'))
            ->groupBy('book_id')
            ->orderByDesc('total_borrowed')
            ->with('book:id,title_ar,title_en,author_ar,author_en')
            ->limit(5)
            ->get();

        return response()->json([
            'status' => true,
            'period' => [
                'from_date' => $fromDate,
                'to_date' => $toDate,
            ],
            'report_1_summary' => [
                'total_orders' => $totalOrders,
                'total_books_borrowed' => (int) $totalBooksBorrowed,
                'total_paid_amount' => (float) $totalRevenue,
                'orders_by_status' => $ordersByStatus,
            ],
            'report_2_top_borrowed_books' => $topBooks,
        ]);
    }
}