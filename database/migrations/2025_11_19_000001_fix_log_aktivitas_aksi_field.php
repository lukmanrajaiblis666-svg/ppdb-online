<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('log_aktivitas', function (Blueprint $table) {
            if (Schema::hasColumn('log_aktivitas', 'aksi')) {
                $table->string('aksi')->nullable()->default(null)->change();
            }
        });
    }

    public function down()
    {
        Schema::table('log_aktivitas', function (Blueprint $table) {
            if (Schema::hasColumn('log_aktivitas', 'aksi')) {
                $table->string('aksi')->nullable(false)->change();
            }
        });
    }
};