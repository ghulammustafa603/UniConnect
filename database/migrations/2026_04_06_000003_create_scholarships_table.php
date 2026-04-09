<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('scholarships', function (Blueprint $table) {
            $table->integer('scholarship_id')->autoIncrement();
            $table->integer('university_id');
            $table->string('title');
            $table->decimal('amount', 10, 2);
            $table->text('eligibility_criteria');
            $table->date('deadline');
            $table->timestamp('created_at')->useCurrent();

            $table->foreign('university_id')->references('university_id')->on('universities')->onDelete('cascade');
        });
    }

    public function down()
    {
        Schema::dropIfExists('scholarships');
    }
};
