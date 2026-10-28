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
        Schema::table('surat_peringatan', function (Blueprint $table) {
            if (! Schema::hasColumn('surat_peringatan', 'no_sp1')) {
                $table->string('no_sp1', 100)->nullable()->after('kurang_setor');
            }
            if (! Schema::hasColumn('surat_peringatan', 'tanggal_sp1')) {
                $table->date('tanggal_sp1')->nullable()->after('no_sp1');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('surat_peringatan', function (Blueprint $table) {
            $columns = [];
            if (Schema::hasColumn('surat_peringatan', 'no_sp1')) {
                $columns[] = 'no_sp1';
            }
            if (Schema::hasColumn('surat_peringatan', 'tanggal_sp1')) {
                $columns[] = 'tanggal_sp1';
            }
            if (! empty($columns)) {
                $table->dropColumn($columns);
            }
        });
    }
};
