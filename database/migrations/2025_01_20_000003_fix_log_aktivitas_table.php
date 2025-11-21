<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('log_aktivitas', function (Blueprint $table) {
            if (!Schema::hasColumn('log_aktivitas', 'created_at')) {
                $table->timestamps();
            }
            if (!Schema::hasColumn('log_aktivitas', 'aktivitas')) {
                $table->string('aktivitas')->nullable();
            }
            if (!Schema::hasColumn('log_aktivitas', 'deskripsi')) {
                $table->text('deskripsi')->nullable();
            }
            if (!Schema::hasColumn('log_aktivitas', 'data')) {
                $table->json('data')->nullable();
            }
        });
    }

    public function down()
    {
        // Don't drop columns in down method
    }
};