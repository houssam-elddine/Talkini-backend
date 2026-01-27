<?php

namespace App\Http\Controllers;

use App\Models\Message;
use Illuminate\Http\Request;

class MessageController extends Controller
{

    public function index($receiverId)
    {
        $sender = auth()->user()->id;
        $messages = Message::where('sender_id', $sender)
            ->where('receive_id', $sender)->orWhere('receive_id', $sender)
            ->where('receive_id', $receiverId)
            ->get();

        return response()->json([
            'messages' => $messages
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'receive_id' => 'required|exists:users,id',
            'content' => 'required|string',
        ]);

        $message = Message::create([
            'sender_id' => $request->user()->id,
            'receive_id' => $validated['receive_id'],
            'content' => $validated['content'],
        ]);

        broadcast(new \App\Events\MessageSent($message))->toOthers();

        return response()->json([
            'status' => 201,
            'message' => 'Message sent successfully.'
        ], 201);
    }

    public function show(Message $message)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Message $message)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Message $message)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Message $message)
    {
        //
    }
}
