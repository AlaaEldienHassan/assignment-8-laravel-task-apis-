<?php

namespace App\Http\Controllers;

use App\Models\Book;
use Illuminate\Http\Request;

class booksController extends Controller
{
    //
    public function index(Request $request)
    {
        $query = Book::with('category');
        if ($request->category_id) {
            $query->where('category_id', $request->category_id);
        }

        $books = $query->paginate(3);

        return response()->json([
            'message' => 'Books retrieved successfully',
            'data' => $books
        ], 200);
    }

    public function show($id)
    {
        $book = Book::with('category:id,name')->find($id);
        if (!$book) {
            return response()->json([
                'message' => 'not found',
                'data' => null
            ], 404);
        }


        return response()->json([
            'message' => 'Books retrieved successfully',
            'data' => $book
        ], 200);

    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:100'],
            'author' => ['required', 'string', 'max:100'],
            'price' => ['required', 'numeric'],
            'category_id' => ['required', 'exists:categories,id']
        ]);

        $book = Book::create($data);
        return response()->json([
            'message' => 'Book created successfully',
            'data' => $book
        ], 201);
    }

    public function update(Request $request, $id)
    {
        $book = Book::with('category:id,name')->find($id);
        if (!$book) {
            return response()->json([
                'message' => 'not found',
                'data' => null
            ], 404);
        }

        $data = $request->validate([
            'title' => ['sometimes', 'required', 'string', 'max:100'],
            'author' => ['sometimes', 'required', 'string', 'max:100'],
            'price' => ['sometimes', 'required', 'numeric'],
            'category_id' => ['sometimes', 'required', 'exists:categories,id']
        ]);

        $book->update($data);
        return response()->json([
            'message' => 'Book updated successfully',
            'data' => $book
        ], 200);
    }

    public function destroy($id)
    {
        $book = Book::with('category:id,name')->find($id);
        if (!$book) {
            return response()->json([
                'message' => 'not found',
                'data' => null
            ], 404);
        }
        $book->delete();
        return response()->json([
            'message' => 'Book deleted successfully',
            'data' => $book
        ], 200);
    }
}