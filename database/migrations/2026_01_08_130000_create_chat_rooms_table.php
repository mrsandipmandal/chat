<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('chat_rooms', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('type')->default('group'); // 'one_to_one' or 'group'
            $table->string('name')->nullable();
            $table->unsignedBigInteger('created_by')->nullable();
            $table->timestamp('last_message_at')->nullable();
            $table->timestamps();

            $table->index('created_by');
        });
    }

    public function down()
    {
        Schema::dropIfExists('chat_rooms');
    }
};
