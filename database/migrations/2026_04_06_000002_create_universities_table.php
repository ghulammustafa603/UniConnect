<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('universities', function (Blueprint $table) {
            $table->integer('university_id')->autoIncrement();
            $table->string('name');
            $table->string('country');
            $table->integer('ranking');
            $table->text('programs');
            $table->decimal('tuition_fee', 10, 2);
            $table->string('website');
        });
    }

    public function down()
    {
        Schema::dropIfExists('universities');
    }
};
