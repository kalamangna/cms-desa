<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Jalankan migrasi penambahan kolom sinkronisasi Siskeudes.
     */
    public function up(): void
    {
        Schema::table('budget_realizations', function (Blueprint $table) {
            if (! Schema::hasColumn('budget_realizations', 'source')) {
                $table->string('source', 32)->default('manual')->after('realization_amount');
            }
            if (! Schema::hasColumn('budget_realizations', 'external_code')) {
                $table->string('external_code', 64)->nullable()->after('source');
            }
            if (! Schema::hasColumn('budget_realizations', 'synced_at')) {
                $table->timestamp('synced_at')->nullable()->after('external_code');
            }

            $table->index(['year', 'source', 'external_code'], 'budget_realizations_sync_lookup_idx');
        });
    }

    /**
     * Kembalikan perubahan skema jika migrasi dibatalkan.
     */
    public function down(): void
    {
        Schema::table('budget_realizations', function (Blueprint $table) {
            $table->dropIndex('budget_realizations_sync_lookup_idx');

            if (Schema::hasColumn('budget_realizations', 'synced_at')) {
                $table->dropColumn('synced_at');
            }
            if (Schema::hasColumn('budget_realizations', 'external_code')) {
                $table->dropColumn('external_code');
            }
            if (Schema::hasColumn('budget_realizations', 'source')) {
                $table->dropColumn('source');
            }
        });
    }
};
