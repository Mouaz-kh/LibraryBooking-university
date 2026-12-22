<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\StoreBookRequest;
use App\Http\Requests\Api\UpdateBookRequest;
use App\Http\Resources\BookResource;
use App\Models\Book;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class BookController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $query = Book::with('category');

        // فلترة حسب التصنيف
        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        // فلترة الكتب المتوفرة فقط إذا طلب المستخدم ذلك
        if ($request->boolean('available_only')) {
            $query->where('available_quantity', '>', 0);
        }

        // البحث باسم الكتاب أو المؤلف أو التصنيف (عربي وإنكليزي)
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('title_ar', 'like', "%{$search}%")
                  ->orWhere('title_en', 'like', "%{$search}%")
                  ->orWhere('author_ar', 'like', "%{$search}%")
                  ->orWhere('author_en', 'like', "%{$search}%")
                  ->orWhereHas('category', function ($catQuery) use ($search) {
                      $catQuery->where('name_ar', 'like', "%{$search}%")
                               ->orWhere('name_en', 'like', "%{$search}%");
                  });
            });
        }

        $books = $query->latest()->get();

        return response()->json([
            'status' => true,
            'data' => BookResource::collection($books),
        ]);
    }

    public function store(StoreBookRequest $request): JsonResponse
    {
        $data = $request->validated();

        if ($request->hasFile('cover_image')) {
            $data['cover_image'] = $request->file('cover_image')->store('books', 'public');
        }

        $book = Book::create($data);
        $book->load('category');

        return response()->json([
            'status' => true,
            'message' => 'تمت إضافة الكتاب بنجاح',
            'data' => new BookResource($book),
        ], 201);
    }

    public function show(Book $book): JsonResponse
    {
        $book->load('category');

        return response()->json([
            'status' => true,
            'data' => new BookResource($book),
        ]);
    }

    public function update(UpdateBookRequest $request, Book $book): JsonResponse
    {
        $data = $request->validated();

        if ($request->hasFile('cover_image')) {
            if ($book->cover_image) {
                Storage::disk('public')->delete($book->cover_image);
            }
            $data['cover_image'] = $request->file('cover_image')->store('books', 'public');
        }

        $book->update($data);
        $book->load('category');

        return response()->json([
            'status' => true,
            'message' => 'تم تحديث بيانات الكتاب بنجاح',
            'data' => new BookResource($book),
        ]);
    }

    public function destroy(Request $request, Book $book): JsonResponse
    {
        if (!$request->user()->isAdmin()) {
            return response()->json(['status' => false, 'message' => 'غير مصرح لك بهذا الإجراء'], 403);
        }

        if ($book->cover_image) {
            Storage::disk('public')->delete($book->cover_image);
        }

        $book->delete();

        return response()->json([
            'status' => true,
            'message' => 'تم حذف الكتاب بنجاح',
        ]);
    }
}