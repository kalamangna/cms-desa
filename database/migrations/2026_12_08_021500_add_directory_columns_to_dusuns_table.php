<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('dusuns', function (Blueprint $table): void {
            if (! Schema::hasColumn('dusuns', 'head_phone')) {
                $table->string('head_phone', 30)->nullable()->after('head_name');
            }
            if (! Schema::hasColumn('dusuns', 'rt_rw_directory')) {
                $table->json('rt_rw_directory')->nullable()->after('total_rw');
            }
            if (! Schema::hasColumn('dusuns', 'show_public_contacts')) {
                $table->boolean('show_public_contacts')->default(true)->after('rt_rw_directory');
            }
        });
    }

    public function down(): void
    {
        Schema::table('dusuns', function (Blueprint $table): void {
            $cols = array_values(array_filter([
                Schema::hasColumn('dusuns', 'head_phone') ? 'head_phone' : null,
                Schema::hasColumn('dusuns', 'rt_rw_directory') ? 'rt_rw_directory' : null,
                Schema::hasColumn('dusuns', 'show_public_contacts') ? 'show_public_contacts' : null,
            ]));

            if ($cols !== []) {
                $table->dropColumn($cols);
            }
        });
    }
};
