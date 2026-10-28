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
            if (! Schema::hasColumn('surat_peringatan', 'no_sp2')) {
                $table->string('no_sp2', 100)->nullable()->after('tanggal_sp1');
            }
            if (! Schema::hasColumn('surat_peringatan', 'tanggal_sp2')) {
                $table->date('tanggal_sp2')->nullable()->after('no_sp2');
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
            if (Schema::hasColumn('surat_peringatan', 'no_sp2')) {
                $columns[] = 'no_sp2';
            }
            if (Schema::hasColumn('surat_peringatan', 'tanggal_sp2')) {
                $columns[] = 'tanggal_sp2';
            }
            if (! empty($columns)) {
                $table->dropColumn($columns);
            }
        });
    }
};
