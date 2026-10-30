<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (Schema::hasTable('trans_non_tunai')) {
            Schema::table('trans_non_tunai', function (Blueprint $table) {
                if (! Schema::hasIndex('trans_non_tunai', 'tnt_tahun_bulan_status_nilai_idx')) {
                    $table->index(['tahun', 'bulan', 'status', 'total_nilai'], 'tnt_tahun_bulan_status_nilai_idx');
                }
                if (! Schema::hasIndex('trans_non_tunai', 'tnt_merchant_tahun_bulan_idx')) {
                    $table->index(['merchant_id', 'tahun', 'bulan', 'status'], 'tnt_merchant_tahun_bulan_idx');
                }
                if (! Schema::hasIndex('trans_non_tunai', 'tnt_created_at_idx')) {
                    $table->index(['created_at'], 'tnt_created_at_idx');
                }
            });
        }

        if (Schema::hasTable('trans_tunai')) {
            Schema::table('trans_tunai', function (Blueprint $table) {
                if (! Schema::hasIndex('trans_tunai', 'tt_jukir_tgl_idx')) {
                    $table->index(['jukir_id', 'tgl_transaksi'], 'tt_jukir_tgl_idx');
                }
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasTable('trans_non_tunai')) {
            Schema::table('trans_non_tunai', function (Blueprint $table) {
                if (Schema::hasIndex('trans_non_tunai', 'tnt_tahun_bulan_status_nilai_idx')) {
                    $table->dropIndex('tnt_tahun_bulan_status_nilai_idx');
                }
                if (Schema::hasIndex('trans_non_tunai', 'tnt_merchant_tahun_bulan_idx')) {
                    $table->dropIndex('tnt_merchant_tahun_bulan_idx');
                }
                if (Schema::hasIndex('trans_non_tunai', 'tnt_created_at_idx')) {
                    $table->dropIndex('tnt_created_at_idx');
                }
            });
        }

        if (Schema::hasTable('trans_tunai')) {
            Schema::table('trans_tunai', function (Blueprint $table) {
                if (Schema::hasIndex('trans_tunai', 'tt_jukir_tgl_idx')) {
                    $table->dropIndex('tt_jukir_tgl_idx');
                }
            });
        }
    }
};
