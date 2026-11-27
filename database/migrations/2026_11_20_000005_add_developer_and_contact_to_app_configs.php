<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('app_configs', function (Blueprint $table) {
            $table->string('developer_name')->default('Nazmul Islam')->after('theme_dark_mode');
            $table->string('developer_facebook')->default('https://facebook.com')->after('developer_name');
            $table->string('admin_whatsapp')->default('+8801700000000')->after('developer_facebook');
            $table->string('admin_telegram')->default('https://t.me/mrtunnelvpn')->after('admin_whatsapp');
            $table->string('admin_email')->default('support@mrtunnelvpn.com')->after('admin_telegram');
        });
    }

    public function down(): void
    {
        Schema::table('app_configs', function (Blueprint $table) {
            $table->dropColumn([
                'developer_name',
                'developer_facebook',
                'admin_whatsapp',
                'admin_telegram',
                'admin_email',
            ]);
        });
    }
};
