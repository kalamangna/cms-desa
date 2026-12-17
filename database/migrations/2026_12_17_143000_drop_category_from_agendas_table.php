<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Menghapus kolom category dari tabel agendas untuk menyederhanakan input dan tampilan agenda.
     */
    public function up(): void
    {
        if (Schema::hasColumn('agendas', 'category')) {
            Schema::table('agendas', function (Blueprint $table) {
                $table->dropIndex(['category']);
                $table->dropColumn('category');
            });
        }
    }

    public function down(): void
    {
        if (! Schema::hasColumn('agendas', 'category')) {
            Schema::table('agendas', function (Blueprint $table) {
                $table->string('category', 60)->default('Pemerintahan')->index()->after('slug');
            });
        }
    }
};
