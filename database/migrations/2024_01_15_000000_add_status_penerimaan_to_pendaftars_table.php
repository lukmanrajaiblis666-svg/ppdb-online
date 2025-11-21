<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('pendaftars', function (Blueprint $table) {
            $table->enum('status_penerimaan', ['menunggu', 'diterima', 'ditolak'])->default('menunggu')->after('status');
            $table->timestamp('tgl_keputusan')->nullable()->after('status_penerimaan');
            $table->string('user_keputusan')->nullable()->after('tgl_keputusan');
        });
    }

    public function down()
    {
        Schema::table('pendaftars', function (Blueprint $table) {
            $table->dropColumn(['status_penerimaan', 'tgl_keputusan', 'user_keputusan']);
        });
    }
};