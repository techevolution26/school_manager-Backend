<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\ApiController;
use App\Models\Question;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Symfony\Component\HttpFoundation\Response;

class QuestionController extends ApiController {
    /**
    * Display a paginated listing of questions.
    */

    public function index() {
        $questions = Question::withCount( 'options' )
        ->orderBy( 'created_at', 'desc' )
        ->paginate( 25 );

        return $this->success( $questions );
    }

    /**
    * Store a newly created question in storage.
    */

    public function store( Request $request ) {
        $data = $request->validate( [
            'type'   => [ 'required', Rule::in( [ 'mcq', 'essay', 'true_false' ] ) ],
            'prompt' => 'required|string',
            'points' => 'required|integer|min:1',
        ] );

        $question = Question::create( $data );

        return $this->success(
            $question->loadCount( 'options' ),
            'Question created',
            Response::HTTP_CREATED
        );
    }

    /**
    * Display the specified question.
    */

    public function show( Question $question ) {
        return $this->success(
            $question->load( 'options', 'exams' )
        );
    }

    /**
    * Update the specified question in storage.
    */

    public function update( Request $request, Question $question ) {
        $data = $request->validate( [
            'type'   => [ 'sometimes', 'required', Rule::in( [ 'mcq', 'essay', 'true_false' ] ) ],
            'prompt' => 'sometimes|required|string',
            'points' => 'sometimes|required|integer|min:1',
        ] );

        $question->update( $data );

        return $this->success(
            $question->loadCount( 'options' ),
            'Question updated'
        );
    }

    /**
    * Remove the specified question from storage.
    */

    public function destroy( Question $question ) {
        $question->delete();

        return response()->noContent();
    }
}
