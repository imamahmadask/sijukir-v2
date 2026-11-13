<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (Schema::hasTable('target')) {
            Schema::table('target', function (Blueprint $table) {
                if (! Schema::hasColumn('target', 'target_awal')) {
                    $table->bigInteger('target_awal')->nullable()->after('target');
                }
                if (! Schema::hasColumn('target', 'tgl_perubahan_target')) {
                    $table->date('tgl_perubahan_target')->nullable()->after('target_awal');
                }
            });

            // Backfill existing data so target_awal equals initial target
            DB::table('target')->whereNull('target_awal')->update([
                'target_awal' => DB::raw('target'),
            ]);
        }

        if (Schema::hasTable('target_kategoris')) {
            Schema::table('target_kategoris', function (Blueprint $table) {
                if (! Schema::hasColumn('target_kategoris', 'target_awal')) {
                    $table->bigInteger('target_awal')->nullable()->after('target');
                }
            });

            DB::table('target_kategoris')->whereNull('target_awal')->update([
                'target_awal' => DB::raw('target'),
            ]);
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasTable('target')) {
            Schema::table('target', function (Blueprint $table) {
                $columns = [];
                if (Schema::hasColumn('target', 'target_awal')) {
                    $columns[] = 'target_awal';
                }
                if (Schema::hasColumn('target', 'tgl_perubahan_target')) {
                    $columns[] = 'tgl_perubahan_target';
                }
                if (! empty($columns)) {
                    $table->dropColumn($columns);
                }
            });
        }

        if (Schema::hasTable('target_kategoris')) {
            Schema::table('target_kategoris', function (Blueprint $table) {
                if (Schema::hasColumn('target_kategoris', 'target_awal')) {
                    $table->dropColumn(['target_awal']);
                }
            });
        }
    }
};
