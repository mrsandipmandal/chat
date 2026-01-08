<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ChatMessage;
use App\Models\ChatRoom;
use App\Models\ChatRoomUser;
use App\Events\MessageSent;
use App\Events\TypingEvent;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;

class ChatController extends Controller
{
    public function sendMessage(Request $request)
    {
        $userId = Auth::id() ?: session('usersl');

        $msg = ChatMessage::create([
            'chat_room_id' => $request->room_id,
            'from_user_id' => $userId,
            'message' => $request->message,
            'message_type' => 'text'
        ]);

        // Update last_message_at on room
        ChatRoom::where('id', $request->room_id)->update(['last_message_at' => now()]);

        broadcast(new MessageSent($msg))->toOthers();

        return response()->json($msg);
    }

    public function typing(Request $request)
    {
        $userName = Auth::user()->name ?? session('name');
        broadcast(new TypingEvent($request->room_id, $userName))->toOthers();
        return response()->json(['ok' => true]);
    }

    public function upload(Request $request)
    {
        $request->validate([
            'file' => 'required|file|max:8192',
            'room_id' => 'required|integer'
        ]);

        $file = $request->file('file');
        $path = $file->store('chat_files', 'public');

        $userId = Auth::id() ?: session('usersl');

        $msg = ChatMessage::create([
            'chat_room_id' => $request->room_id,
            'from_user_id' => $userId,
            'message' => null,
            'message_type' => 'file',
            'file_path' => $path,
            'file_name' => $file->getClientOriginalName(),
            'file_mime' => $file->getClientMimeType(),
        ]);

        ChatRoom::where('id', $request->room_id)->update(['last_message_at' => now()]);

        broadcast(new MessageSent($msg))->toOthers();

        return response()->json($msg);
    }

    public function markSeen(Request $request)
    {
        $userId = Auth::id() ?: session('usersl');
        ChatRoomUser::where('chat_room_id', $request->room_id)
            ->where('user_sl', $userId)
            ->update(['last_read_at' => now()]);

        return response()->json(['ok' => true]);
    }

    public function history(Request $request)
    {
        $messages = ChatMessage::where('chat_room_id', $request->room_id)->orderBy('created_at', 'asc')->get();
        return response()->json($messages);
    }
}
