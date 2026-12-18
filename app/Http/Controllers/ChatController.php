<?php

namespace App\Http\Controllers;

use App\Models\Chat;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ChatController extends Controller
{

    public function fetchmessages()
    {
        $messages = Chat::with('member','parent.member')->orderBy('created_at', 'desc')->get();
        return response()->json($messages);
    }

    public function sendMessage(Request $request)
    {
        Chat::create([
            'sender_id' => Auth()->guard('member')->id(),
            'message' => $request->message,
            'parent_id' => $request->parent_id,
            
        ]);
        return response()->json(['success' => true]);
    }

    public function delete($id)
{
    $chat = Chat::findOrFail($id);

    if ($chat->sender_id != Auth::guard('member')->id()) {
        return response()->json(['error' => 'Unauthorized'], 403);
    }

    $chat->delete();
    return response()->json(['success' => true]);
}
}
