<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ChatMessage extends Model
{
    use HasFactory;

    protected $fillable = ['chat_room_id', 'from_user_id', 'message', 'message_type', 'file_path', 'file_name', 'file_mime'];

    public function room() {
        return $this->belongsTo(ChatRoom::class, 'chat_room_id');
    }

    public function sender() {
        return $this->belongsTo(Signup::class, 'from_user_id', 'sl');
    }
}

