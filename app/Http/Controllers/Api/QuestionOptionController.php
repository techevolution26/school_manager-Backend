<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\ApiController;
use App\Models\QuestionOption;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class QuestionOptionController extends ApiController {
    /**
    * Display a list of all options ( optional: for admin/debug ).
    */

    public function index() {
        $options = QuestionOption::with( 'question' )->paginate( 50 );

        return $this->success( $options );
    }

    /**
    * Store a newly created question option.
    */

    public function store( Request $request ) {
        $data = $request->validate( [
            'question_id' => 'required|exists:questions,id',
            'text'        => 'required|string',
            'is_correct'  => 'required|boolean',
        ] );

        $option = QuestionOption::create( $data );

        return $this->success( $option, 'Option added', Response::HTTP_CREATED );
    }

    /**
    * Display the specified question option.
    */

    public function show( QuestionOption $questionOption ) {
        return $this->success( $questionOption->load( 'question' ) );
    }

    /**
    * Update the specified question option.
    */

    public function update( Request $request, QuestionOption $questionOption ) {
        $data = $request->validate( [
            'text'       => 'sometimes|required|string',
            'is_correct' => 'sometimes|required|boolean',
        ] );

        $questionOption->update( $data );

        return $this->success( $questionOption, 'Option updated' );
    }

    /**
    * Remove the specified question option.
    */

    public function destroy( QuestionOption $questionOption ) {
        $questionOption->delete();

        return response()->noContent();
    }
}
