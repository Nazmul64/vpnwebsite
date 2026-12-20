<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('servers')) {
            Schema::create('servers', function (Blueprint $table) {
                $table->id();
                $table->string('name', 100);
                $table->string('country_code', 5)->default('DE');
                $table->string('protocol', 30)->default('vless');
                $table->string('host', 150);
                $table->unsignedInteger('port')->default(443);
                $table->string('uuid', 64);
                $table->string('ws_path', 120)->default('/mktunnel');
                $table->string('sni', 150)->nullable();
                $table->string('security', 30)->default('tls');
                $table->boolean('is_active')->default(true);
                $table->timestamps();
            });
            return;
        }

        Schema::table('servers', function (Blueprint $table) {
            if (!Schema::hasColumn('servers', 'host')) {
                $table->string('host', 150)->nullable()->after('protocol');
            }
            if (!Schema::hasColumn('servers', 'port')) {
                $table->unsignedInteger('port')->default(443)->after('host');
            }
            if (!Schema::hasColumn('servers', 'uuid')) {
                $table->string('uuid', 64)->nullable()->after('port');
            }
            if (!Schema::hasColumn('servers', 'ws_path')) {
                $table->string('ws_path', 120)->nullable()->default('/mktunnel')->after('uuid');
            }
            if (!Schema::hasColumn('servers', 'sni')) {
                $table->string('sni', 150)->nullable()->after('ws_path');
            }
            if (!Schema::hasColumn('servers', 'security')) {
                $table->string('security', 30)->default('tls')->after('sni');
            }
            if (!Schema::hasColumn('servers', 'is_active')) {
                $table->boolean('is_active')->default(true)->after('security');
            }
        });
    }

    public function down(): void
    {
        if (!Schema::hasTable('servers')) {
            return;
        }

        Schema::table('servers', function (Blueprint $table) {
            $cols = ['host', 'port', 'uuid', 'ws_path', 'sni', 'security'];
            foreach ($cols as $col) {
                if (Schema::hasColumn('servers', $col)) {
                    $table->dropColumn($col);
                }
            }
        });
    }
};
