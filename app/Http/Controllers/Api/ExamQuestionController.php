<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\ApiController;
use App\Models\Exam;
use App\Models\Question;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\Response;

class ExamQuestionController extends ApiController
{
    /**
     * Attach a question to an exam.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'exam_id'     => 'required|exists:exams,id',
            'question_id' => 'required|exists:questions,id',
            'order'       => 'nullable|integer',
        ]);

        $exam = Exam::findOrFail($data['exam_id']);

        // Check if already attached
        if ($exam->questions()->where('question_id', $data['question_id'])->exists()) {
            return $this->error('Question already added to this exam.', Response::HTTP_CONFLICT);
        }

        $exam->questions()->attach($data['question_id'], [
            'order' => $data['order'] ?? $exam->questions()->count() + 1
        ]);

        return $this->success(null, 'Question attached to exam', Response::HTTP_CREATED);
    }

    /**
     * Detach a question from an exam.
     */
    public function destroy(Request $request)
    {
        $data = $request->validate([
            'exam_id'     => 'required|exists:exams,id',
            'question_id' => 'required|exists:questions,id',
        ]);

        $exam = Exam::findOrFail($data['exam_id']);

        $exam->questions()->detach($data['question_id']);

        return response()->noContent();
    }
}
