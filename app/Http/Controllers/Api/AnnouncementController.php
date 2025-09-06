<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\ApiController;
use App\Models\Announcement;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Symfony\Component\HttpFoundation\Response;

class AnnouncementController extends ApiController {
    /**
    * Display a paginated listing of announcements.
    */

    public function index() {
        $announcements = Announcement::orderBy( 'published_at', 'desc' )
        ->paginate( 25 );

        return $this->success( $announcements );
    }

    /**
    * Store a newly created announcement.
    */

    public function store( Request $request ) {
        $data = $request->validate( [
            'title'        => 'required|string|max:255',
            'content'      => 'required|string',
            'published_at' => 'sometimes|date',
        ] );

        $announcement = Announcement::create( $data );

        return $this->success(
            $announcement,
            'Announcement created',
            Response::HTTP_CREATED
        );
    }

    /**
    * Display the specified announcement.
    */

    public function show( Announcement $announcement ) {
        return $this->success( $announcement );
    }

    /**
    * Update the specified announcement.
    */

    public function update( Request $request, Announcement $announcement ) {
        $data = $request->validate( [
            'title'        => 'sometimes|required|string|max:255',
            'content'      => 'sometimes|required|string',
            'published_at' => 'sometimes|date',
        ] );

        $announcement->update( $data );

        return $this->success(
            $announcement,
            'Announcement updated'
        );
    }

    /**
    * Remove the specified announcement.
    */

    public function destroy( Announcement $announcement ) {
        $announcement->delete();

        return response()->noContent();
    }
}
