<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('scholarships', function (Blueprint $table) {
            // Adding a source column to track where the data came from
            if (!Schema::hasColumn('scholarships', 'source')) {
                $table->string('source')->default('manual')->after('deadline');
            }
        });
    }

    public function down()
    {
        Schema::table('scholarships', function (Blueprint $table) {
            if (Schema::hasColumn('scholarships', 'source')) {
                $table->dropColumn('source');
            }
        });
    }
};
