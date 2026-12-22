<?php

namespace App\Observers;

use App\Models\ActivityLog;
use App\Models\Book;
use Illuminate\Support\Facades\Auth;

class BookObserver
{
    public function created(Book $book): void
    {
        ActivityLog::create([
            'user_id' => Auth::id(),
            'action' => 'created',
            'model_type' => Book::class,
            'model_id' => $book->id,
            'description' => "تمت إضافة كتاب جديد: {$book->title_ar}",
            'new_values' => $book->toArray(),
            'ip_address' => request()?->ip(),
        ]);
    }

    public function updated(Book $book): void
    {
        ActivityLog::create([
            'user_id' => Auth::id(),
            'action' => 'updated',
            'model_type' => Book::class,
            'model_id' => $book->id,
            'description' => "تم تعديل بيانات الكتاب: {$book->title_ar}",
            'old_values' => $book->getOriginal(),
            'new_values' => $book->getChanges(),
            'ip_address' => request()?->ip(),
        ]);
    }

    public function deleted(Book $book): void
    {
        ActivityLog::create([
            'user_id' => Auth::id(),
            'action' => 'deleted',
            'model_type' => Book::class,
            'model_id' => $book->id,
            'description' => "تم حذف الكتاب: {$book->title_ar}",
            'old_values' => $book->toArray(),
            'ip_address' => request()?->ip(),
        ]);
    }
}