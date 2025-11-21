<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        // Cek dulu apakah tabel sudah ada
        if (!Schema::hasTable('log_aktivitas')) {
            Schema::create('log_aktivitas', function (Blueprint $table) {
                $table->id();
                $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
                $table->string('aktivitas');
                $table->text('deskripsi');
                $table->json('data')->nullable();
                $table->timestamps();
            });
        } else {
            // Jika tabel sudah ada, modifikasi struktur yang diperlukan
            Schema::table('log_aktivitas', function (Blueprint $table) {
                // Tambahkan pengecekan untuk setiap kolom
                if (!Schema::hasColumn('log_aktivitas', 'aktivitas')) {
                    $table->string('aktivitas');
                }

                if (!Schema::hasColumn('log_aktivitas', 'deskripsi')) {
                    $table->text('deskripsi');
                }

                if (!Schema::hasColumn('log_aktivitas', 'data')) {
                    $table->json('data')->nullable();
                }
            });
        }
    }

    public function down()
    {
        // Jangan drop table di down() karena mungkin digunakan migration lain
        Schema::table('log_aktivitas', function (Blueprint $table) {
            // Hapus kolom yang ditambahkan jika perlu
            if (Schema::hasColumn('log_aktivitas', 'aktivitas')) {
                $table->dropColumn('aktivitas');
            }

            if (Schema::hasColumn('log_aktivitas', 'deskripsi')) {
                $table->dropColumn('deskripsi');
            }

            if (Schema::hasColumn('log_aktivitas', 'data')) {
                $table->dropColumn('data');
            }
        });
    }
};
