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
        // 1. Global Countries Metadata Table
        if (!Schema::hasTable('countries')) {
            Schema::create('countries', function (Blueprint $table) {
                $table->id();
                $table->string('iso_code', 10)->unique();
                $table->string('country_name', 100);
                $table->string('flag', 50)->nullable();
                $table->string('phone_code', 20)->nullable();
                $table->boolean('is_active')->default(true);
                $table->timestamps();
            });
        }

        // 2. Global Operators Metadata Table
        if (!Schema::hasTable('operators')) {
            Schema::create('operators', function (Blueprint $table) {
                $table->id();
                $table->foreignId('country_id')->nullable()->constrained('countries')->nullOnDelete();
                $table->string('country_code', 10)->index();
                $table->string('operator_name', 100);
                $table->string('mcc', 10)->nullable()->index();
                $table->string('mnc', 10)->nullable()->index();
                $table->string('operator_code', 30)->nullable();
                $table->string('logo', 150)->nullable();
                $table->boolean('is_active')->default(true);
                $table->timestamps();
            });
        }

        // 3. Remote Configuration Providers Table
        if (!Schema::hasTable('configuration_providers')) {
            Schema::create('configuration_providers', function (Blueprint $table) {
                $table->id();
                $table->string('provider_name', 100);
                $table->string('provider_slug', 100)->unique();
                $table->string('api_url', 255)->nullable();
                $table->string('authentication_type', 50)->default('api_key');
                $table->text('api_key')->nullable();
                $table->integer('sync_interval_minutes')->default(30);
                $table->string('status', 30)->default('active'); // active, inactive, error
                $table->integer('cached_configs_count')->default(0);
                $table->timestamp('last_synced_at')->nullable();
                $table->timestamps();
            });
        }

        // 4. VPN Dynamic Configurations Table
        if (!Schema::hasTable('vpn_configurations')) {
            Schema::create('vpn_configurations', function (Blueprint $table) {
                $table->id();
                $table->foreignId('provider_id')->nullable()->constrained('configuration_providers')->nullOnDelete();
                $table->string('configuration_name', 150);
                $table->string('subtitle', 200)->nullable();
                $table->string('country_code', 10)->index();
                $table->string('operator_name', 100)->nullable()->index();
                $table->string('mcc', 10)->nullable()->index();
                $table->string('mnc', 10)->nullable()->index();
                $table->string('protocol', 50)->default('OPENVPN'); // OVPN, SSH_WS, V2RAY, SLOWDNS
                $table->string('configuration_reference', 255)->nullable();
                $table->text('payload_data')->nullable();
                $table->string('sni_host', 255)->nullable();
                $table->string('proxy_host', 255)->nullable();
                $table->integer('proxy_port')->default(80);
                $table->boolean('is_local')->default(true);
                $table->string('status', 30)->default('active');
                $table->integer('sort_order')->default(0);
                $table->timestamp('expires_at')->nullable();
                $table->timestamp('last_verified_at')->nullable();
                $table->timestamps();
            });
        }

        // 5. API Sync Logs Table
        if (!Schema::hasTable('api_sync_logs')) {
            Schema::create('api_sync_logs', function (Blueprint $table) {
                $table->id();
                $table->foreignId('provider_id')->nullable()->constrained('configuration_providers')->nullOnDelete();
                $table->string('sync_type', 50)->default('auto');
                $table->string('status', 30)->default('success');
                $table->text('response_summary')->nullable();
                $table->timestamp('synced_at')->nullable();
                $table->timestamps();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('api_sync_logs');
        Schema::dropIfExists('vpn_configurations');
        Schema::dropIfExists('configuration_providers');
        Schema::dropIfExists('operators');
        Schema::dropIfExists('countries');
    }
};
