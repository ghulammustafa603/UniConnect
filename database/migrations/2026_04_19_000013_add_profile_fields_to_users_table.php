<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->decimal('cgpa', 3, 2)->nullable()->after('program_interest');
            $table->integer('family_income')->nullable()->after('cgpa');
            $table->integer('university_id')->nullable()->after('family_income');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['cgpa', 'family_income', 'university_id']);
        });
    }
};
