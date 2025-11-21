<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('log_aktivitas', function (Blueprint $table) {
            if (!Schema::hasColumn('log_aktivitas', 'waktu')) {
                $table->timestamp('waktu')->default(now());
            } else {
                // Modify existing column to have default value
                $table->timestamp('waktu')->default(now())->change();
            }
        });
    }

    public function down()
    {
        Schema::table('log_aktivitas', function (Blueprint $table) {
            if (Schema::hasColumn('log_aktivitas', 'waktu')) {
                $table->dropColumn('waktu');
            }
        });
    }
};