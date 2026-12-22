<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\NotificationResource;
use App\Models\Notification;
use App\Models\OrderItem;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class NotificationController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $user = $request->user();

        // توليد تنبيهات تلقائية للمستعير بالكتب التي اقترب موعد إرجاعها (خلال يومين)
        if (!$user->isAdmin()) {
            $upcomingItems = OrderItem::whereHas('order', function ($q) use ($user) {
                $q->where('user_id', $user->id)->whereIn('status', ['sent', 'received']);
            })
            ->where('is_returned', false)
            ->whereDate('return_date', '<=', Carbon::now()->addDays(2))
            ->with('book')
            ->get();

            foreach ($upcomingItems as $item) {
                $exists = Notification::where('user_id', $user->id)
                    ->where('type', 'return_reminder')
                    ->whereJsonContains('data->order_item_id', $item->id)
                    ->exists();

                if (!$exists && $item->book) {
                    $daysLeft = Carbon::now()->startOfDay()->diffInDays($item->return_date, false);
                    $msgAr = $daysLeft >= 0
                        ? "متبقي {$daysLeft} يوم لإرجاع كتاب: {$item->book->title_ar}"
                        : "تأخر موعد إرجاع كتاب ({$item->book->title_ar}) بمقدار " . abs($daysLeft) . " يوم";
                    $msgEn = $daysLeft >= 0
                        ? "{$daysLeft} day(s) left to return book: {$item->book->title_en}"
                        : "Return date for ({$item->book->title_en}) is overdue by " . abs($daysLeft) . " day(s)";

                    Notification::create([
                        'user_id' => $user->id,
                        'title_ar' => 'تذكير بموعد إرجاع كتاب',
                        'title_en' => 'Book Return Reminder',
                        'body_ar' => $msgAr,
                        'body_en' => $msgEn,
                        'type' => 'return_reminder',
                        'data' => ['order_item_id' => $item->id, 'book_id' => $item->book_id],
                    ]);
                }
            }
        }

        $notifications = $user->notifications()->latest()->get();

        return response()->json([
            'status' => true,
            'unread_count' => $user->notifications()->whereNull('read_at')->count(),
            'data' => NotificationResource::collection($notifications),
        ]);
    }

    public function markAsRead(Request $request, Notification $notification): JsonResponse
    {
        if ($notification->user_id !== $request->user()->id) {
            return response()->json(['status' => false, 'message' => 'غير مصرح لك'], 403);
        }

        $notification->update(['read_at' => now()]);

        return response()->json([
            'status' => true,
            'message' => 'تم تحديد الإشعار كمقروء',
        ]);
    }
}