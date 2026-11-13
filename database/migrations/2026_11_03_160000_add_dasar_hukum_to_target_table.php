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
        if (Schema::hasTable('target')) {
            Schema::table('target', function (Blueprint $table) {
                if (! Schema::hasColumn('target', 'dasar_hukum')) {
                    $table->text('dasar_hukum')->nullable()->after('tgl_perubahan_target');
                }
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasTable('target')) {
            Schema::table('target', function (Blueprint $table) {
                if (Schema::hasColumn('target', 'dasar_hukum')) {
                    $table->dropColumn(['dasar_hukum']);
                }
            });
        }
    }
};
