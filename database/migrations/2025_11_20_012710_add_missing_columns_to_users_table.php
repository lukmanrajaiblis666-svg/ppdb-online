<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            if (!Schema::hasColumn('users', 'nama')) {
                $table->string('nama')->after('id');
            }
            if (!Schema::hasColumn('users', 'alamat')) {
                $table->string('alamat', 500)->nullable()->after('hp');
            }
            if (!Schema::hasColumn('users', 'kota')) {
                $table->string('kota', 100)->nullable()->after('alamat');
            }
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['nama', 'alamat', 'kota']);
        });
    }
};