<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\ApiController;
use App\Models\Book;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Symfony\Component\HttpFoundation\Response;

class BookController extends ApiController
{
    /**
     * Display a paginated listing of books.
     */
    public function index()
    {
        $books = Book::orderBy('title')
                     ->paginate(25);

        return $this->success($books);
    }

    /**
     * Store a newly created book in storage.
     */
    public function store(Request $request)
    {
        $tenantId = app('currentTenant')->id;

        $data = $request->validate([
            'isbn'             => [
                'required',
                'string',
                'max:32',
                Rule::unique('books','isbn')->where('tenant_id',$tenantId),
            ],
            'title'            => 'required|string|max:255',
            'author'           => 'required|string|max:255',
            'copies_total'     => 'required|integer|min:1',
            'copies_available' => 'sometimes|integer|min:0',
        ]);

        // If copies_available not given, default to copies_total
        $data['copies_available'] = $data['copies_available'] ?? $data['copies_total'];

        $book = Book::create($data);

        return $this->success(
            $book,
            'Book created',
            Response::HTTP_CREATED
        );
    }

    /**
     * Display the specified book.
     */
    public function show(Book $book)
    {
        return $this->success($book);
    }

    /**
     * Update the specified book in storage.
     */
    public function update(Request $request, Book $book)
    {
        $tenantId = app('currentTenant')->id;

        $data = $request->validate([
            'isbn'             => [
                'sometimes','required','string','max:32',
                Rule::unique('books','isbn')
                    ->ignore($book->id)
                    ->where('tenant_id',$tenantId),
            ],
            'title'            => 'sometimes|required|string|max:255',
            'author'           => 'sometimes|required|string|max:255',
            'copies_total'     => 'sometimes|required|integer|min:1',
            'copies_available' => 'sometimes|required|integer|min:0',
        ]);

        $book->update($data);

        return $this->success($book, 'Book updated');
    }

    /**
     * Remove the specified book from storage.
     */
    public function destroy(Book $book)
    {
        $book->delete();

        return response()->noContent();
    }
}
