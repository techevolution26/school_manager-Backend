<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\StudentAnswer;
use Illuminate\Http\Request;

class StudentAnswerController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $answers = StudentAnswer::paginate(25);
        return response()->json(['data' => $answers]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'student_id'   => 'required|exists:users,id',
            'exam_id'      => 'required|exists:exams,id',
            'question_id'  => 'required|exists:questions,id',
            'answer'       => 'nullable|string',
            'selected_option_id' => 'nullable|exists:question_options,id',
            'is_correct'   => 'nullable|boolean',
        ]);

        $answer = StudentAnswer::create($data);

        return response()->json(['data' => $answer], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(StudentAnswer $studentAnswer)
    {
        return response()->json(['data' => $studentAnswer]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, StudentAnswer $studentAnswer)
    {
        $data = $request->validate([
            'answer'             => 'sometimes|string|nullable',
            'selected_option_id' => 'sometimes|exists:question_options,id|nullable',
            'is_correct'         => 'sometimes|boolean|nullable',
        ]);

        $studentAnswer->update($data);

        return response()->json(['data' => $studentAnswer, 'message' => 'Updated successfully']);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(StudentAnswer $studentAnswer)
    {
        $studentAnswer->delete();
        return response()->json(['message' => 'Deleted'], 204);
    }
}
