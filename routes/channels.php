<?php

use Illuminate\Support\Facades\Broadcast;

/*
|--------------------------------------------------------------------------
| Broadcast Channels
|--------------------------------------------------------------------------
|
| Here you may register all of the event broadcasting channels that your
| application supports. The given channel authorization callbacks are
| used to check if an authenticated user can listen to the channel.
|
*/

Broadcast::channel('App.Models.User.{id}', function ($user, $id) {
    return (int) $user->id === (int) $id;
});

// Authorize private chat channels (1-to-1 and group)
Broadcast::channel('private-chat.{roomId}', function ($user, $roomId) {
    // Allow if user is part of the chat room
    return \App\Models\ChatRoomUser::where('chat_room_id', $roomId)
        ->where('user_sl', $user->sl)
        ->exists();
});

// Presence channel for a chat room (tracks online users)
Broadcast::channel('presence-chat.{roomId}', function ($user, $roomId) {
    // Same guard: user must belong to room
    if (\App\Models\ChatRoomUser::where('chat_room_id', $roomId)->where('user_sl', $user->sl)->exists()) {
        return ['sl' => $user->sl, 'name' => $user->name, 'username' => $user->username];
    }
    return false;
});
