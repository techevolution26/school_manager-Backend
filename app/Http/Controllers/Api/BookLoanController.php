<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\ApiController;
use App\Models\BookLoan;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Symfony\Component\HttpFoundation\Response;

class BookLoanController extends ApiController {
    /**
    * List paginated book loans.
    */

    public function index() {
        $loans = BookLoan::with( [ 'book', 'student' ] )
        ->orderBy( 'issued_at', 'desc' )
        ->paginate( 25 );

        return $this->success( $loans );
    }

    /**
    * Create a new book loan.
    */

    public function store( Request $request ) {
        $tenantId = app( 'currentTenant' )->id;

        $data = $request->validate( [
            'book_id'    => [
                'required',
                Rule::exists( 'books', 'id' )->where( 'tenant_id', $tenantId )
                ->where( 'copies_available', '>', 0 ),
            ],
            'student_id' => [
                'required',
                Rule::exists( 'users', 'id' )->where( 'tenant_id', $tenantId ),
            ],
            'due_at'     => 'required|date|after_or_equal:issued_at',
            'issued_at'  => 'sometimes|date',
        ] );

        $loan = BookLoan::create( [
            'book_id'    => $data[ 'book_id' ],
            'student_id' => $data[ 'student_id' ],
            'issued_at'  => $data[ 'issued_at' ] ?? now(),
            'due_at'     => $data[ 'due_at' ],
        ] );

        return $this->success(
            $loan->load( [ 'book', 'student' ] ),
            'Book loan created',
            Response::HTTP_CREATED
        );
    }

    /**
    * Show a single book loan.
    */

    public function show( BookLoan $bookLoan ) {
        return $this->success(
            $bookLoan->load( [ 'book', 'student' ] )
        );
    }

    /**
    * Update a book loan ( e.g. mark returned ).
    */

    public function update( Request $request, BookLoan $bookLoan ) {
        $data = $request->validate( [
            'returned_at' => 'required|date|after_or_equal:issued_at',
            'due_at'      => 'sometimes|date|after_or_equal:issued_at',
        ] );

        $bookLoan->update( $data );

        return $this->success(
            $bookLoan->load( [ 'book', 'student' ] ),
            'Book loan updated'
        );
    }

    /**
    * Delete a book loan record.
    */

    public function destroy( BookLoan $bookLoan ) {
        // If not returned, increment availability before delete
        if ( !$bookLoan->returned_at ) {
            $bookLoan->book()->increment( 'copies_available' );
        }

        $bookLoan->delete();

        return response()->noContent();
    }
}
