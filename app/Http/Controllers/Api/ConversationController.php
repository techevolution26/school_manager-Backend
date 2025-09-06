<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\ApiController;
use App\Models\Conversation;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class ConversationController extends ApiController
{
    /**
     * Display a paginated listing of conversations.
     */
    public function index()
    {
        $convos = Conversation::withCount('messages')
                              ->orderBy('created_at','desc')
                              ->paginate(25);

        return $this->success($convos);
    }

    /**
     * Store a newly created conversation.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'subject' => 'nullable|string|max:255',
        ]);

        $conv = Conversation::create([
            'subject' => $data['subject'] ?? null,
        ]);

        return $this->success(
            $conv,
            'Conversation created',
            Response::HTTP_CREATED
        );
    }

    /**
     * Display the specified conversation with its messages.
     */
    public function show(Conversation $conversation)
    {
        $conversation->load(['messages' => function($q) {
            $q->orderBy('created_at','asc');
        }]);

        return $this->success($conversation);
    }

    /**
     * Update the specified conversation (e.g. change subject).
     */
    public function update(Request $request, Conversation $conversation)
    {
        $data = $request->validate([
            'subject' => 'required|string|max:255',
        ]);

        $conversation->update($data);

        return $this->success($conversation, 'Conversation updated');
    }

    /**
     * Remove the specified conversation and its messages.
     */
    public function destroy(Conversation $conversation)
    {
        // Cascade delete via FK on messages table
        $conversation->delete();

        return response()->noContent();
    }
}
