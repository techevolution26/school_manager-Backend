<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\ApiController;
use App\Models\Message;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Symfony\Component\HttpFoundation\Response;

class MessageController extends ApiController
{
    /**
     * List messages, optionally filtered by conversation_id.
     */
    public function index(Request $request)
    {
        $query = Message::with('sender');

        if ($request->filled('conversation_id')) {
            $query->where('conversation_id', $request->input('conversation_id'));
        }

        $messages = $query->orderBy('created_at','asc')->paginate(50);

        return $this->success($messages);
    }

    /**
     * Store a newly created message.
     */
    public function store(Request $request)
    {
        $tenantId = app('currentTenant')->id;
        $userId   = auth()->id();

        $data = $request->validate([
            'conversation_id' => [
                'required',
                Rule::exists('conversations','id')->where('tenant_id',$tenantId),
            ],
            'body'            => 'required|string',
        ]);

        $message = Message::create([
            'conversation_id' => $data['conversation_id'],
            'sender_id'       => $userId,
            'body'            => $data['body'],
        ]);

        return $this->success(
            $message->load('sender'),
            'Message sent',
            Response::HTTP_CREATED
        );
    }

    /**
     * Display the specified message.
     */
    public function show(Message $message)
    {
        return $this->success($message->load('sender','conversation'));
    }

    /**
     * Update the specified message's body.
     */
    public function update(Request $request, Message $message)
    {
        // Only the sender may edit
        if ($message->sender_id !== auth()->id()) {
            abort(Response::HTTP_FORBIDDEN, 'Unauthorized');
        }

        $data = $request->validate([
            'body' => 'required|string',
        ]);

        $message->update(['body' => $data['body']]);

        return $this->success($message, 'Message updated');
    }

    /**
     * Remove the specified message.
     */
    public function destroy(Message $message)
    {
        // Only the sender or an admin may delete
        if ($message->sender_id !== auth()->id() && ! auth()->user()->hasRole('admin')) {
            abort(Response::HTTP_FORBIDDEN, 'Unauthorized');
        }

        $message->delete();

        return response()->noContent();
    }
}
