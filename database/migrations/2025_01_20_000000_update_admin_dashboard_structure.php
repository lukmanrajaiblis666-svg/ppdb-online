<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        // Update users table for coordinate data
        if (!Schema::hasColumn('users', 'latitude')) {
            Schema::table('users', function (Blueprint $table) {
                $table->decimal('latitude', 10, 8)->nullable();
                $table->decimal('longitude', 11, 8)->nullable();
                $table->string('kecamatan')->nullable();
                $table->string('kelurahan')->nullable();
            });
        }

        // Update pendaftar_berkas table structure
        if (Schema::hasTable('pendaftar_berkas')) {
            Schema::table('pendaftar_berkas', function (Blueprint $table) {
                if (!Schema::hasColumn('pendaftar_berkas', 'jenis_berkas')) {
                    $table->string('jenis_berkas')->nullable();
                }
                if (!Schema::hasColumn('pendaftar_berkas', 'file_path')) {
                    $table->string('file_path')->nullable();
                }
                if (!Schema::hasColumn('pendaftar_berkas', 'status')) {
                    $table->enum('status', ['pending', 'approved', 'rejected'])->default('pending');
                }
                if (!Schema::hasColumn('pendaftar_berkas', 'verified_by')) {
                    $table->string('verified_by')->nullable();
                }
                if (!Schema::hasColumn('pendaftar_berkas', 'verified_at')) {
                    $table->timestamp('verified_at')->nullable();
                }
            });
        }

        // Update pendaftar_data_siswa table for coordinate data
        if (Schema::hasTable('pendaftar_data_siswa')) {
            Schema::table('pendaftar_data_siswa', function (Blueprint $table) {
                if (!Schema::hasColumn('pendaftar_data_siswa', 'latitude')) {
                    $table->decimal('latitude', 10, 8)->nullable();
                }
                if (!Schema::hasColumn('pendaftar_data_siswa', 'longitude')) {
                    $table->decimal('longitude', 11, 8)->nullable();
                }
                if (!Schema::hasColumn('pendaftar_data_siswa', 'kecamatan')) {
                    $table->string('kecamatan')->nullable();
                }
                if (!Schema::hasColumn('pendaftar_data_siswa', 'kelurahan')) {
                    $table->string('kelurahan')->nullable();
                }
            });
        }
    }

    public function down()
    {
        // Rollback changes if needed
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['latitude', 'longitude', 'kecamatan', 'kelurahan']);
        });
        
        if (Schema::hasTable('pendaftar_berkas')) {
            Schema::table('pendaftar_berkas', function (Blueprint $table) {
                $table->dropColumn(['jenis_berkas', 'file_path', 'status', 'verified_by', 'verified_at']);
            });
        }
        
        if (Schema::hasTable('pendaftar_data_siswa')) {
            Schema::table('pendaftar_data_siswa', function (Blueprint $table) {
                $table->dropColumn(['latitude', 'longitude', 'kecamatan', 'kelurahan']);
            });
        }
    }
};