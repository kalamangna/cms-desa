<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('officials', function (Blueprint $table): void {
            if (! Schema::hasColumn('officials', 'source')) {
                $table->string('source', 20)->default('manual')->after('order');
                $table->index('source', 'officials_source_index');
            }
        });
    }

    public function down(): void
    {
        Schema::table('officials', function (Blueprint $table): void {
            if (Schema::hasColumn('officials', 'source')) {
                $table->dropIndex('officials_source_index');
                $table->dropColumn('source');
            }
        });
    }
};
