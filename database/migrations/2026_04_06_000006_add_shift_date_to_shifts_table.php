<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('shifts', function (Blueprint $table) {
            // Cek dulu, kalau belum ada baru tambahin. Kalau sudah ada, lewatin.
            if (!Schema::hasColumn('shifts', 'shift_date')) {
                $table->date('shift_date')->after('user_id');
            }
        });
    }

    public function down()
    {
        Schema::table('shifts', function (Blueprint $table) {
            $table->dropColumn('shift_date');
        });
    }
};