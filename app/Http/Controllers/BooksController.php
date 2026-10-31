<?php

namespace App\Http\Controllers;

use App\Models\Book;
use Illuminate\Http\Request;

class BooksController extends Controller
{
    // GET /books
    public function index()
    {
        $books = Book::OrderBy("id", "DESC")->paginate(10);

        $outPut = [
            "message" => "books",
            "results" => $books
        ];

        return response()->json($books, 200);
    }

    // POST /books
    public function store(Request $request)
    {
        $this->validate($request, [
            'title' => 'required|max:150',
            'author' => 'required|max:100',
            'publisher' => 'required|max:100',
            'isbn' => 'required|max:20',
            'year' => 'required|integer',
            'price' => 'required|integer',
            'stock' => 'integer'
        ]);

        $input = $request->all();
        $book = Book::create($input);

        return response()->json($book, 201);
    }

    // GET /book/{id}
    public function show($id)
    {
        $book = Book::find($id);

        if (!$book) {
            abort(404);
        }

        return response()->json($book, 200);
    }

    // PUT /book/{id}
    public function update(Request $request, $id)
    {
        $input = $request->all();

        $book = Book::find($id);

        if (!$book) {
            abort(404);
        }

        $this->validate($request, [
            'title' => 'required|max:150',
            'author' => 'required|max:100',
            'publisher' => 'required|max:100',
            'isbn' => 'required|max:20',
            'year' => 'required|integer',
            'price' => 'required|integer',
            'stock' => 'integer'
        ]);

        $book->fill($input);
        $book->save();

        return response()->json($book, 200);
    }

    // DELETE /book/{id}
    public function destroy($id)
    {
        $book = Book::find($id);

        if (!$book) {
            abort(404);
        }

        $book->delete();
        $message = ['message' => 'deleted successfully', 'book_id' => $id];

        return response()->json($message, 200);
    }
}