<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ChatRoomUser extends Model
{
    use HasFactory;

    protected $table = 'chat_room_users';

    protected $fillable = ['chat_room_id', 'user_sl', 'is_admin', 'last_read_at'];

    public function room() {
        return $this->belongsTo(ChatRoom::class, 'chat_room_id');
    }

    public function user() {
        return $this->belongsTo(Signup::class, 'user_sl', 'sl');
    }
}
