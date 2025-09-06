<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\ApiController;
use App\Models\Classroom;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class ClassroomController extends ApiController
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $classrooms = Classroom::with('gradeLevel')
                               ->paginate(25);

        return $this->success($classrooms);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'name'           => 'required|string|max:255',
            'grade_level_id' => 'required|exists:grade_levels,id',
            'description'    => 'nullable|string|max:1000',
        ]);

        $classroom = Classroom::create(array_merge($data, [
            'tenant_id' => app('currentTenant')->id,
        ]));

        return $this->success($classroom, 'Classroom created', Response::HTTP_CREATED);
    }

    /**
     * Display the specified resource.
     */
    public function show(Classroom $classroom)
    {
        $classroom->load('gradeLevel');
        return $this->success($classroom);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Classroom $classroom)
    {
        $data = $request->validate([
            'name'           => 'sometimes|required|string|max:255',
            'grade_level_id' => 'sometimes|required|exists:grade_levels,id',
            'description'    => 'nullable|string|max:1000',
        ]);

        $classroom->update($data);
        return $this->success($classroom, 'Classroom updated');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Classroom $classroom)
    {
        $classroom->delete();
        return $this->success(null, 'Classroom deleted', Response::HTTP_NO_CONTENT);
    }
}
