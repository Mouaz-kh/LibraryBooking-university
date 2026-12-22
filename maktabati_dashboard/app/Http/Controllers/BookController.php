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
            'books' => $this->library->books($request->query('search'), $request->query('category')),
            'categories' => $this->library->categories(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'category' => ['required', 'string', 'max:100'],
            'author' => ['required', 'string', 'max:255'],
            'quantity' => ['required', 'integer', 'min:0'],
            'price' => ['required', 'numeric', 'min:0'],
            'description' => ['nullable', 'string', 'max:2000'],
        ]);

        $this->library->addBook($data);

        return redirect()->route('books.index')->with('success', __('Book added successfully.'));
    }
}
