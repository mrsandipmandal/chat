<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('chat_messages', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('chat_room_id');
            $table->unsignedBigInteger('from_user_id');
            $table->text('message')->nullable();
            $table->string('message_type')->default('text'); // 'text' or 'file'
            $table->string('file_path')->nullable();
            $table->string('file_name')->nullable();
            $table->string('file_mime')->nullable();
            $table->timestamps();

            $table->foreign('chat_room_id')->references('id')->on('chat_rooms')->onDelete('cascade');
            $table->index(['chat_room_id', 'from_user_id']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('chat_messages');
    }
};
