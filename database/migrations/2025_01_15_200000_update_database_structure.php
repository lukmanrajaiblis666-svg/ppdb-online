<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up()
    {
        // Update users table sesuai spesifikasi
        Schema::table('users', function (Blueprint $table) {
            // Cek dulu apakah kolom 'name' ada, jika ada rename ke 'nama'
            if (Schema::hasColumn('users', 'name')) {
                $table->renameColumn('name', 'nama');
            }

            // Modify email column - hanya ubah length
            if (Schema::hasColumn('users', 'email')) {
                $table->string('email', 120)->change();
            }

            // Add hp column jika belum ada
            if (!Schema::hasColumn('users', 'hp')) {
                $table->string('hp', 20)->nullable()->after('email');
            }

            // Modify role column - handle dengan try catch
            if (Schema::hasColumn('users', 'role')) {
                try {
                    $table->enum('role', ['pendaftar', 'admin', 'verifikator_adm', 'keuangan', 'kepsek'])->default('pendaftar')->change();
                } catch (\Exception $e) {
                    // Jika gagal modify enum, mungkin karena data conflict, skip dulu
                }
            }

            // Add aktif column jika belum ada
            if (!Schema::hasColumn('users', 'aktif')) {
                $table->tinyInteger('aktif')->default(1)->after('role');
            }
        });

        // Tambahkan unique constraint untuk email secara manual jika belum ada
        $indexExists = DB::select("
            SELECT COUNT(*) as count FROM information_schema.statistics
            WHERE table_schema = DATABASE()
            AND table_name = 'users'
            AND index_name = 'users_email_unique'
        ");

        if ($indexExists[0]->count == 0) {
            Schema::table('users', function (Blueprint $table) {
                $table->unique('email', 'users_email_unique');
            });
        }

        // Update gelombangs table - HANYA JIKA TABEL ADA
        if (Schema::hasTable('gelombangs')) {
            Schema::table('gelombangs', function (Blueprint $table) {
                // Add tahun column jika belum ada
                if (!Schema::hasColumn('gelombangs', 'tahun')) {
                    $table->integer('tahun')->after('nama');
                }

                // Add biaya_daftar column jika belum ada
                if (!Schema::hasColumn('gelombangs', 'biaya_daftar')) {
                    $table->decimal('biaya_daftar', 12, 2)->default(500000)->after('tgl_selesai');
                }
            });
        }

        // Update pendaftars table - HANYA JIKA TABEL ADA
        if (Schema::hasTable('pendaftars')) {
            Schema::table('pendaftars', function (Blueprint $table) {
                // Modify status column - handle dengan try catch
                if (Schema::hasColumn('pendaftars', 'status')) {
                    try {
                        $table->enum('status', ['SUBMIT', 'ADM_PASS', 'ADM_REJECT', 'PAID'])->default('SUBMIT')->change();
                    } catch (\Exception $e) {
                        // Skip jika gagal
                    }
                }

                // Add verification columns jika belum ada
                if (!Schema::hasColumn('pendaftars', 'user_verifikasi_adm')) {
                    $table->string('user_verifikasi_adm', 100)->nullable()->after('status');
                }

                if (!Schema::hasColumn('pendaftars', 'tgl_verifikasi_adm')) {
                    $table->datetime('tgl_verifikasi_adm')->nullable()->after('user_verifikasi_adm');
                }

                if (!Schema::hasColumn('pendaftars', 'user_verifikasi_payment')) {
                    $table->string('user_verifikasi_payment', 100)->nullable()->after('tgl_verifikasi_adm');
                }

                if (!Schema::hasColumn('pendaftars', 'tgl_verifikasi_payment')) {
                    $table->datetime('tgl_verifikasi_payment')->nullable()->after('user_verifikasi_payment');
                }
            });
        }

        // Update pendaftar_data_siswa table - HANYA JIKA TABEL ADA
        if (Schema::hasTable('pendaftar_data_siswa')) {
            Schema::table('pendaftar_data_siswa', function (Blueprint $table) {
                // Add lat lng columns jika belum ada
                if (!Schema::hasColumn('pendaftar_data_siswa', 'lat')) {
                    $table->decimal('lat', 10, 7)->nullable()->after('wilayah_id');
                }

                if (!Schema::hasColumn('pendaftar_data_siswa', 'lng')) {
                    $table->decimal('lng', 10, 7)->nullable()->after('lat');
                }
            });
        }

        // Update pendaftar_data_ortu table - HANYA JIKA TABEL ADA
        if (Schema::hasTable('pendaftar_data_ortu')) {
            Schema::table('pendaftar_data_ortu', function (Blueprint $table) {
                // Add new columns jika belum ada
                if (!Schema::hasColumn('pendaftar_data_ortu', 'hp_ayah')) {
                    $table->string('hp_ayah', 20)->nullable()->after('pekerjaan_ayah');
                }

                if (!Schema::hasColumn('pendaftar_data_ortu', 'hp_ibu')) {
                    $table->string('hp_ibu', 20)->nullable()->after('pekerjaan_ibu');
                }

                if (!Schema::hasColumn('pendaftar_data_ortu', 'wali_nama')) {
                    $table->string('wali_nama', 120)->nullable()->after('hp_ibu');
                }

                if (!Schema::hasColumn('pendaftar_data_ortu', 'wali_hp')) {
                    $table->string('wali_hp', 20)->nullable()->after('wali_nama');
                }
            });
        }

        // Create log_aktivitas table jika belum ada
        if (!Schema::hasTable('log_aktivitas')) {
            Schema::create('log_aktivitas', function (Blueprint $table) {
                $table->bigIncrements('id');
                $table->unsignedBigInteger('user_id')->nullable();
                $table->string('aksi', 100);
                $table->string('objek', 100)->nullable();
                $table->json('objek_data')->nullable();
                $table->datetime('waktu');
                $table->string('ip', 45)->nullable();

                $table->foreign('user_id')->references('id')->on('users')->onDelete('set null');
                $table->index(['user_id', 'waktu']);
            });
        }
    }

    public function down()
    {
        // Drop log_aktivitas table
        Schema::dropIfExists('log_aktivitas');

        // Revert users table
        Schema::table('users', function (Blueprint $table) {
            // Kembalikan nama kolom
            if (Schema::hasColumn('users', 'nama')) {
                $table->renameColumn('nama', 'name');
            }

            // Drop columns yang ditambahkan
            if (Schema::hasColumn('users', 'hp')) {
                $table->dropColumn('hp');
            }
            if (Schema::hasColumn('users', 'aktif')) {
                $table->dropColumn('aktif');
            }

            // Kembalikan role ke default
            if (Schema::hasColumn('users', 'role')) {
                try {
                    $table->string('role')->default('user')->change();
                } catch (\Exception $e) {
                    // Skip jika gagal
                }
            }

            // Kembalikan email ke length semula
            if (Schema::hasColumn('users', 'email')) {
                try {
                    $table->string('email', 255)->change();
                } catch (\Exception $e) {
                    // Skip jika gagal
                }
            }
        });

        // Hapus unique constraint jika ada
        $indexExists = DB::select("
            SELECT COUNT(*) as count FROM information_schema.statistics
            WHERE table_schema = DATABASE()
            AND table_name = 'users'
            AND index_name = 'users_email_unique'
        ");

        if ($indexExists[0]->count > 0) {
            Schema::table('users', function (Blueprint $table) {
                $table->dropUnique('users_email_unique');
            });
        }

        // Revert gelombangs table - HANYA JIKA TABEL ADA
        if (Schema::hasTable('gelombangs')) {
            Schema::table('gelombangs', function (Blueprint $table) {
                if (Schema::hasColumn('gelombangs', 'tahun')) {
                    $table->dropColumn('tahun');
                }
                if (Schema::hasColumn('gelombangs', 'biaya_daftar')) {
                    $table->dropColumn('biaya_daftar');
                }
            });
        }

        // Revert pendaftars table - HANYA JIKA TABEL ADA
        if (Schema::hasTable('pendaftars')) {
            Schema::table('pendaftars', function (Blueprint $table) {
                $columnsToDrop = [
                    'user_verifikasi_adm',
                    'tgl_verifikasi_adm',
                    'user_verifikasi_payment',
                    'tgl_verifikasi_payment'
                ];

                foreach ($columnsToDrop as $column) {
                    if (Schema::hasColumn('pendaftars', $column)) {
                        $table->dropColumn($column);
                    }
                }
            });
        }

        // Revert pendaftar_data_siswa table - HANYA JIKA TABEL ADA
        if (Schema::hasTable('pendaftar_data_siswa')) {
            Schema::table('pendaftar_data_siswa', function (Blueprint $table) {
                if (Schema::hasColumn('pendaftar_data_siswa', 'lat')) {
                    $table->dropColumn('lat');
                }
                if (Schema::hasColumn('pendaftar_data_siswa', 'lng')) {
                    $table->dropColumn('lng');
                }
            });
        }

        // Revert pendaftar_data_ortu table - HANYA JIKA TABEL ADA
        if (Schema::hasTable('pendaftar_data_ortu')) {
            Schema::table('pendaftar_data_ortu', function (Blueprint $table) {
                $columnsToDrop = ['hp_ayah', 'hp_ibu', 'wali_nama', 'wali_hp'];

                foreach ($columnsToDrop as $column) {
                    if (Schema::hasColumn('pendaftar_data_ortu', $column)) {
                        $table->dropColumn($column);
                    }
                }
            });
        }
    }
};
