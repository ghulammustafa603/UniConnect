<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::dropIfExists('shortlists');
        
        Schema::create('shortlists', function (Blueprint $table) {
            $table->id();
            $table->integer('user_id');
            $table->integer('shortlistable_id');
            $table->string('shortlistable_type');
            $table->timestamps();

            // Foreign key relation safely mapping back to the customized primary key of users
            $table->foreign('user_id')->references('user_id')->on('users')->onDelete('cascade');
            
            // Ensure users cannot shortlist the exact same item multiple times
            $table->unique(['user_id', 'shortlistable_id', 'shortlistable_type'], 'user_shortlist_unique');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('shortlists');
    }
};
