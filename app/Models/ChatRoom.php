<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ChatRoom extends Model
{
    protected $fillable = ['type','name','created_by','last_message_at'];

    public function users()
    {
        return $this->hasMany(ChatRoomUser::class, 'chat_room_id');
    }

    public function messages()
    {
        return $this->hasMany(ChatMessage::class, 'chat_room_id')->orderBy('created_at', 'asc');
    }
}

