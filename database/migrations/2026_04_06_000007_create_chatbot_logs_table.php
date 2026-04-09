<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('chatbot_logs', function (Blueprint $table) {
            $table->integer('bot_id')->autoIncrement();
            $table->integer('user_id');
            $table->string('language');
            $table->text('question');
            $table->text('response');
            $table->timestamp('created_at')->useCurrent();

            $table->foreign('user_id')->references('user_id')->on('users')->onDelete('cascade');
        });
    }

    public function down()
    {
        Schema::dropIfExists('chatbot_logs');
    }
};
