<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('applications', function (Blueprint $table) {
            $table->integer('application_id')->autoIncrement();
            $table->integer('user_id');
            $table->integer('scholarship_id');
            $table->timestamp('application_date')->useCurrent();
            $table->enum('status', ['Pending', 'Approved', 'Rejected']);

            $table->foreign('user_id')->references('user_id')->on('users')->onDelete('cascade');
            $table->foreign('scholarship_id')->references('scholarship_id')->on('scholarships')->onDelete('cascade');
        });
    }

    public function down()
    {
        Schema::dropIfExists('applications');
    }
};
