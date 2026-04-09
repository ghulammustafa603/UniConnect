<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('scholarships', function (Blueprint $table) {
            $table->enum('degree_level', ['Bachelor', 'Master', 'PhD'])->after('amount')->default('Bachelor');
        });

        Schema::table('users', function (Blueprint $table) {
            $table->enum('degree_level', ['Bachelor', 'Master', 'PhD'])->after('role')->default('Bachelor');
        });
    }

    public function down()
    {
        Schema::table('scholarships', function (Blueprint $table) {
            $table->dropColumn('degree_level');
        });

        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('degree_level');
        });
    }
};
