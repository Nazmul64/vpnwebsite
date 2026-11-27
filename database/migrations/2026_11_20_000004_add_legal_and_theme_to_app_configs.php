<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('app_configs', function (Blueprint $table) {
            $table->longText('privacy_policy')->nullable()->after('announcement');
            $table->longText('terms_conditions')->nullable()->after('privacy_policy');
            $table->string('theme_color', 20)->default('#43A047')->after('terms_conditions');
            $table->boolean('theme_dark_mode')->default(false)->after('theme_color');
        });
    }

    public function down(): void
    {
        Schema::table('app_configs', function (Blueprint $table) {
            $table->dropColumn(['privacy_policy', 'terms_conditions', 'theme_color', 'theme_dark_mode']);
        });
    }
};
