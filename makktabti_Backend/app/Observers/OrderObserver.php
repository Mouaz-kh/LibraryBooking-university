<?php

namespace App\Observers;

use App\Models\ActivityLog;
use App\Models\Notification;
use App\Models\Order;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class OrderObserver
{
    public function created(Order $order): void
    {
        ActivityLog::create([
            'user_id' => Auth::id() ?? $order->user_id,
            'action' => 'created',
            'model_type' => Order::class,
            'model_id' => $order->id,
            'description' => "تم إنشاء طلب استعارة جديد رقم #{$order->id}",
            'new_values' => $order->toArray(),
            'ip_address' => request()?->ip(),
        ]);

        // إشعار لصاحب المكتبة (Admins) بوجود طلب استعارة جديد
        $admins = User::where('role', 'admin')->get();
        foreach ($admins as $admin) {
            Notification::create([
                'user_id' => $admin->id,
                'title_ar' => 'طلب استعارة جديد',
                'title_en' => 'New Borrowing Order',
                'body_ar' => "ورد طلب استعارة جديد برقم #{$order->id}",
                'body_en' => "A new borrowing order #{$order->id} has been placed.",
                'type' => 'new_order',
                'data' => ['order_id' => $order->id],
            ]);
        }
    }

    public function updated(Order $order): void
    {
        // 1. خصم كميات الكتب تلقائياً عند تغيير حالة الطلب إلى "تم الإرسال" (sent)
        if ($order->isDirty('status') && $order->status === 'sent' && $order->getOriginal('status') !== 'sent') {
            $order->load('items.book');
            foreach ($order->items as $item) {
                if ($item->book) {
                    $newQty = max(0, $item->book->available_quantity - $item->quantity);
                    $item->book->update(['available_quantity' => $newQty]);
                }
            }

            // إشعار للمستعير بإرسال الطلب وتذكيره بموعد الإرجاع
            $nearestReturn = $order->items->min('return_date');
            Notification::create([
                'user_id' => $order->user_id,
                'title_ar' => 'تم إرسال طلبك',
                'title_en' => 'Order Dispatched',
                'body_ar' => "تم إرسال كتب الطلب #{$order->id}. أقرب موعد للإرجاع: {$nearestReturn}",
                'body_en' => "Your order #{$order->id} has been sent. Nearest return date: {$nearestReturn}",
                'type' => 'order_sent',
                'data' => ['order_id' => $order->id, 'return_date' => $nearestReturn],
            ]);
        }

        // 2. تسجيل التغيير في سجل النشاطات
        ActivityLog::create([
            'user_id' => Auth::id(),
            'action' => 'updated',
            'model_type' => Order::class,
            'model_id' => $order->id,
            'description' => "تم تحديث الطلب رقم #{$order->id}",
            'old_values' => $order->getOriginal(),
            'new_values' => $order->getChanges(),
            'ip_address' => request()?->ip(),
        ]);
    }
}