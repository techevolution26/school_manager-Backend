<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\ApiController;
use App\Models\TermDate;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class TermDateController extends ApiController
{
    /**
     * Display a paginated listing of term dates.
     */
    public function index()
    {
        $terms = TermDate::orderBy('start_date','asc')
                         ->paginate(25);

        return $this->success($terms);
    }

    /**
     * Store a newly created term date in storage.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'term_name'  => 'required|string|max:255',
            'start_date' => 'required|date',
            'end_date'   => 'required|date|after_or_equal:start_date',
        ]);

        $term = TermDate::create($data);

        return $this->success(
            $term,
            'Term date created',
            Response::HTTP_CREATED
        );
    }

    /**
     * Display the specified term date.
     */
    public function show(TermDate $termDate)
    {
        return $this->success($termDate);
    }

    /**
     * Update the specified term date in storage.
     */
    public function update(Request $request, TermDate $termDate)
    {
        $data = $request->validate([
            'term_name'  => 'sometimes|required|string|max:255',
            'start_date' => 'sometimes|required|date',
            'end_date'   => 'sometimes|required|date|after_or_equal:start_date',
        ]);

        $termDate->update($data);

        return $this->success(
            $termDate,
            'Term date updated'
        );
    }

    /**
     * Remove the specified term date from storage.
     */
    public function destroy(TermDate $termDate)
    {
        $termDate->delete();

        return response()->noContent();
    }
}
