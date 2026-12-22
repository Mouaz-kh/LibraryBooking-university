<?php

namespace App\Http\Controllers;

use App\Services\LibraryService;
use Illuminate\Http\Request;

class BookController extends Controller
{
    public function __construct(private LibraryService $library) {}

    public function index(Request $request)
    {
        return view('books.index', [
            'books' => $this->library->books($request->query('search'), $request->integer('category') ?: null),
            'categories' => $this->library->categories(),
        ]);
    }

    public function store(Request $request)
    {
        // same field names and rules as the backend (StoreBookRequest)
        $data = $request->validate([
            'title_ar' => ['required', 'string', 'max:255'],
            'title_en' => ['required', 'string', 'max:255'],
            'author_ar' => ['required', 'string', 'max:255'],
            'author_en' => ['required', 'string', 'max:255'],
            'category_id' => ['required', 'integer'],
            'available_quantity' => ['required', 'integer', 'min:0'],
            'price' => ['required', 'numeric', 'min:0'],
            'description_ar' => ['nullable', 'string'],
            'description_en' => ['nullable', 'string'],
        ]);

        $this->library->addBook($data);

        return redirect()->route('books.index')->with('success', __('Book added successfully.'));
    }
}
