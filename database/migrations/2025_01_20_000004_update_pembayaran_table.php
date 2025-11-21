<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('pembayaran', function (Blueprint $table) {
            if (!Schema::hasColumn('pembayaran', 'verified_by')) {
                $table->string('verified_by')->nullable();
            }
            if (!Schema::hasColumn('pembayaran', 'verified_at')) {
                $table->timestamp('verified_at')->nullable();
            }
        });
    }

    public function down()
    {
        Schema::table('pembayaran', function (Blueprint $table) {
            if (Schema::hasColumn('pembayaran', 'verified_by')) {
                $table->dropColumn('verified_by');
            }
            if (Schema::hasColumn('pembayaran', 'verified_at')) {
                $table->dropColumn('verified_at');
            }
        });
    }
};