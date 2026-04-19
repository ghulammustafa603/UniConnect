<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('universities', function (Blueprint $table) {
            $table->dropColumn('tuition_fee');
        });
    }

    public function down()
    {
        Schema::table('universities', function (Blueprint $table) {
            $table->decimal('tuition_fee', 10, 2)->nullable();
        });
    }
};
