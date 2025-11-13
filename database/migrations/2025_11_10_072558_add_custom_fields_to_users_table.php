<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('users', function (Blueprint $table) {
            // Add nama column
            if (!Schema::hasColumn('users', 'name')) {
                $table->string('name', 100)->after('id');
            }
            
            // Add hp column
            if (!Schema::hasColumn('users', 'hp')) {
                $table->string('hp', 20)->nullable()->after('email');
            }
            
            // Add role column
            if (!Schema::hasColumn('users', 'role')) {
                $table->enum('role', ['pendaftar', 'admin', 'verifikator_adm', 'keuangan', 'kepsek'])->after('password');
            }
            
            // Add aktif column
            if (!Schema::hasColumn('users', 'aktif')) {
                $table->boolean('aktif')->default(true)->after('role');
            }
        });
    }

    public function down()
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['nama', 'hp', 'role', 'aktif']);
        });
    }
};