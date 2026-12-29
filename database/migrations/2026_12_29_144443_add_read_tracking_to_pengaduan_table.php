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
        if (! Schema::hasTable('pengaduan')) {
            return;
        }

        Schema::table('pengaduan', function (Blueprint $table): void {
            if (! Schema::hasColumn('pengaduan', 'read_at')) {
                $table->timestamp('read_at')->nullable()->after('edited_by');
                $table->index('read_at', 'pengaduan_read_at_index');
            }

            if (! Schema::hasColumn('pengaduan', 'read_by')) {
                $table->string('read_by')->nullable()->after('read_at');
            }
        });

        // Tandai semua data pengaduan lama yang sudah ada sebagai sudah dibaca
        DB::table('pengaduan')
            ->whereNull('read_at')
            ->update([
                'read_at' => DB::raw('COALESCE(updated_at, created_at, CURRENT_TIMESTAMP)'),
            ]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (! Schema::hasTable('pengaduan')) {
            return;
        }

        Schema::table('pengaduan', function (Blueprint $table): void {
            if (Schema::hasColumn('pengaduan', 'read_at')) {
                $table->dropIndex('pengaduan_read_at_index');
                $table->dropColumn('read_at');
            }

            if (Schema::hasColumn('pengaduan', 'read_by')) {
                $table->dropColumn('read_by');
            }
        });
    }
};
