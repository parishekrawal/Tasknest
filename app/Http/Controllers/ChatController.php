<?php

namespace App\Http\Controllers;

use App\Models\Conversation;
use App\Models\Message;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ChatController extends Controller
{

    public function startConversation()
    {
        $conversation = Conversation::create([
            'user_id' => Auth::id(),
        ]);

        return redirect()->route('chat.show', $conversation->id)->with('success', 'New conversation started!');
    }

    public function index(){
        $conversations = Conversation::where('user_id', Auth::id())->get();
        return view('chat.index', compact('conversations'));
    }

    public function show($id)
    {
        $conversation = Conversation::with('messages.sender')->findOrFail($id);
        return view('chat.show', compact('conversation'));
    }

    public function sendMessage(Request $request, $id)
    {
        $request->validate(['message' => 'required|string']);

        Message::create([
            'conversation_id' => $id,
            'sender_id' => Auth::id(),
            'message' => $request->message,
        ]);

        return back()->with('success', 'Message sent!');
    }

    public function fetchMessages($id)
    {
        $conversation = Conversation::with('messages.sender')->findOrFail($id);
        return response()->json($conversation->messages);
    }
}