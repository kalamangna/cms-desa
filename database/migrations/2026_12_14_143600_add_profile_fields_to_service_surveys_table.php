<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('service_surveys', function (Blueprint $table) {
            $table->unsignedTinyInteger('age')->nullable()->after('gender');
            $table->string('education', 50)->nullable()->after('age');
            $table->string('occupation', 50)->nullable()->after('education');
        });
    }

    public function down(): void
    {
        Schema::table('service_surveys', function (Blueprint $table) {
            $table->dropColumn(['age', 'education', 'occupation']);
        });
    }
};
