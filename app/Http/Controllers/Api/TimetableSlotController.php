<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\ApiController;
use App\Models\TimetableSlot;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Symfony\Component\HttpFoundation\Response;

class TimetableSlotController extends ApiController
{
    /**
     * Display a paginated listing of timetable slots.
     */
    public function index()
    {
        $slots = TimetableSlot::with(['classroom','class','subject','teacher'])
                              ->orderBy('day_of_week')
                              ->orderBy('starts_at')
                              ->paginate(25);

        return $this->success($slots);
    }

    /**
     * Store a newly created timetable slot.
     */
    public function store(Request $request)
    {
        $tenantId = app('currentTenant')->id;

        $data = $request->validate([
            'classroom_id' => [
                'required',
                Rule::exists('classrooms','id')->where('tenant_id',$tenantId),
            ],
            'class_id'     => [
                'required',
                Rule::exists('classes','id')->where('tenant_id',$tenantId),
            ],
            'subject_id'   => [
                'required',
                Rule::exists('subjects','id')->where('tenant_id',$tenantId),
            ],
            'teacher_id'   => [
                'required',
                Rule::exists('teachers','id')->where('tenant_id',$tenantId),
            ],
            'day_of_week'  => ['required', Rule::in(['mon','tue','wed','thu','fri','sat','sun'])],
            'starts_at'    => 'required|date_format:H:i:s',
            'ends_at'      => 'required|date_format:H:i:s|after:starts_at',
        ]);

        $slot = TimetableSlot::create($data);

        return $this->success(
            $slot->load(['classroom','class','subject','teacher']),
            'Timetable slot created',
            Response::HTTP_CREATED
        );
    }

    /**
     * Display the specified timetable slot.
     */
    public function show(TimetableSlot $timetableSlot)
    {
        return $this->success(
            $timetableSlot->load(['classroom','class','subject','teacher'])
        );
    }

    /**
     * Update the specified timetable slot in storage.
     */
    public function update(Request $request, TimetableSlot $timetableSlot)
    {
        $tenantId = app('currentTenant')->id;

        $data = $request->validate([
            'classroom_id' => [
                'sometimes','required',
                Rule::exists('classrooms','id')->where('tenant_id',$tenantId),
            ],
            'class_id'     => [
                'sometimes','required',
                Rule::exists('classes','id')->where('tenant_id',$tenantId),
            ],
            'subject_id'   => [
                'sometimes','required',
                Rule::exists('subjects','id')->where('tenant_id',$tenantId),
            ],
            'teacher_id'   => [
                'sometimes','required',
                Rule::exists('teachers','id')->where('tenant_id',$tenantId),
            ],
            'day_of_week'  => ['sometimes','required', Rule::in(['mon','tue','wed','thu','fri','sat','sun'])],
            'starts_at'    => 'sometimes|required|date_format:H:i:s',
            'ends_at'      => 'sometimes|required|date_format:H:i:s|after:starts_at',
        ]);

        $timetableSlot->update($data);

        return $this->success(
            $timetableSlot->load(['classroom','class','subject','teacher']),
            'Timetable slot updated'
        );
    }

    /**
     * Remove the specified timetable slot from storage.
     */
    public function destroy(TimetableSlot $timetableSlot)
    {
        $timetableSlot->delete();
        return response()->noContent();
    }
}
