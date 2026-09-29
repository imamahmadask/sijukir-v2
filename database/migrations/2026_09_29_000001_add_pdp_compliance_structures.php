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
        if (! Schema::hasTable('audit_logs')) {
            Schema::create('audit_logs', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('user_id')->nullable();
                $table->string('user_name')->nullable();
                $table->string('user_role', 50)->nullable();
                $table->string('action', 100);
                $table->string('auditable_type', 100)->nullable();
                $table->string('auditable_id', 64)->nullable();
                $table->string('description')->nullable();
                $table->string('ip_address', 45)->nullable();
                $table->string('user_agent', 500)->nullable();
                $table->json('metadata')->nullable();
                $table->timestamps();

                $table->index(['auditable_type', 'auditable_id']);
                $table->index(['user_id', 'created_at']);
                $table->index(['action', 'created_at']);
            });
        }

        if (Schema::hasTable('pengaduan') && ! Schema::hasColumn('pengaduan', 'consent_at')) {
            Schema::table('pengaduan', function (Blueprint $table) {
                $table->timestamp('consent_at')->nullable()->after('edited_by');
            });
        }

        if (Schema::hasTable('jukirs')) {
            Schema::table('jukirs', function (Blueprint $table) {
                $table->text('nik_jukir')->change();

                if (! Schema::hasColumn('jukirs', 'nik_hash')) {
                    $table->string('nik_hash', 64)->nullable()->after('nik_jukir')->index();
                }
            });
        }

        if (Schema::hasTable('korlaps')) {
            Schema::table('korlaps', function (Blueprint $table) {
                $table->text('nik')->change();
            });
        }

        if (Schema::hasTable('jukir_pembantu')) {
            Schema::table('jukir_pembantu', function (Blueprint $table) {
                $table->text('nik')->change();
            });
        }

        if (Schema::hasTable('insidentil')) {
            Schema::table('insidentil', function (Blueprint $table) {
                $table->text('nik')->change();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('audit_logs');

        if (Schema::hasTable('pengaduan') && Schema::hasColumn('pengaduan', 'consent_at')) {
            Schema::table('pengaduan', function (Blueprint $table) {
                $table->dropColumn('consent_at');
            });
        }

        if (Schema::hasTable('jukirs') && Schema::hasColumn('jukirs', 'nik_hash')) {
            Schema::table('jukirs', function (Blueprint $table) {
                $table->dropIndex(['nik_hash']);
                $table->dropColumn('nik_hash');
            });
        }
    }
};
