<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\BookResource;
use App\Models\Book;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class FavoriteController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $books = $request->user()->favoriteBooks()->with('category')->get();

        return response()->json([
            'status' => true,
            'data' => BookResource::collection($books),
        ]);
    }

    public function toggle(Request $request, Book $book): JsonResponse
    {
        $user = $request->user();
        $attached = $user->favoriteBooks()->toggle($book->id);
        $isAdded = count($attached['attached']) > 0;

        return response()->json([
            'status' => true,
            'message' => $isAdded ? 'تمت إضافة الكتاب إلى المفضلة' : 'تمت إزالة الكتاب من المفضلة',
            'is_favorite' => $isAdded,
        ]);
    }
}