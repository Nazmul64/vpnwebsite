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
        Schema::table('preset_configs', function (Blueprint $table) {
            if (!Schema::hasColumn('preset_configs', 'country_code')) {
                $table->string('country_code', 10)->default('BD')->after('subtitle');
            }
            if (!Schema::hasColumn('preset_configs', 'operator_name')) {
                $table->string('operator_name', 100)->nullable()->after('country_code');
            }
            if (!Schema::hasColumn('preset_configs', 'is_local')) {
                $table->boolean('is_local')->default(true)->after('operator_name');
            }
        });
    }

    public function down(): void
    {
        Schema::table('preset_configs', function (Blueprint $table) {
            $table->dropColumn(['country_code', 'operator_name', 'is_local']);
        });
    }
};
