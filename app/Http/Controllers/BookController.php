<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Author;
use Illuminate\Http\Request;

class BookController extends Controller
{
    public function index(Request $request)
    {
        $offset = $request->get('offset', 0);
        $limit = $request->get('limit', 30);
        
        // If both offset and limit are provided, use simple pagination logic
        if ($request->has('offset')) {
            $books = Book::with('author')
                ->offset($offset)
                ->limit($limit)
                ->get();
        } else {
            // Otherwise use standard pagination
            $books = Book::with('author')->paginate($limit);
        }

        return view('books.index', compact('books'));
    }

    public function show($id)
    {
        $book = Book::with('author')->findOrFail($id);
        return view('books.show', compact('book'));
    }

    public function byAuthor(Author $author)
    {
        $author->load('books');
        return view('books.by-author', compact('author'));
    }
}

