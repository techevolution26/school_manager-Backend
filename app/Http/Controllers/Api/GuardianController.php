<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Guardian;
use Illuminate\Http\Request;

class GuardianController extends Controller
{
    /**
     * Display a listing of the guardians.
     */
    public function index()
    {
        $guardians = Guardian::with('students')->paginate(25);
        return response()->json(['data' => $guardians]);
    }

    /**
     * Store a newly created guardian.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'name'        => 'required|string|max:255',
            'email'       => 'required|email|unique:guardians,email',
            'phone'       => 'nullable|string|max:20',
            'address'     => 'nullable|string',
            'student_ids' => 'nullable|array',
            'student_ids.*' => 'exists:users,id',
        ]);

        $guardian = Guardian::create($data);

        if (!empty($data['student_ids'])) {
            $guardian->students()->attach($data['student_ids']);
        }

        return response()->json(['data' => $guardian->load('students')], 201);
    }

    /**
     * Display the specified guardian.
     */
    public function show(Guardian $guardian)
    {
        return response()->json(['data' => $guardian->load('students')]);
    }

    /**
     * Update the specified guardian.
     */
    public function update(Request $request, Guardian $guardian)
    {
        $data = $request->validate([
            'name'        => 'sometimes|required|string|max:255',
            'email'       => 'sometimes|required|email|unique:guardians,email,' . $guardian->id,
            'phone'       => 'nullable|string|max:20',
            'address'     => 'nullable|string',
            'student_ids' => 'nullable|array',
            'student_ids.*' => 'exists:users,id',
        ]);

        $guardian->update($data);

        if (isset($data['student_ids'])) {
            $guardian->students()->sync($data['student_ids']);
        }

        return response()->json(['data' => $guardian->load('students')]);
    }

    /**
     * Remove the specified guardian.
     */
    public function destroy(Guardian $guardian)
    {
        $guardian->students()->detach(); // clean pivot
        $guardian->delete();

        return response()->json(['message' => 'Guardian deleted'], 204);
    }
}
