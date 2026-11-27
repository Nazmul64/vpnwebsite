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
        // 1. Vouchers table
        Schema::create('vouchers', function (Blueprint $table) {
            $table->id();
            $table->string('code', 64)->unique();
            $table->integer('duration_minutes')->default(120); // 2 hours default
            $table->integer('max_uses')->default(1);
            $table->integer('used_count')->default(0);
            $table->timestamp('expires_at')->nullable();
            $table->enum('status', ['active', 'expired', 'exhausted', 'revoked'])->default('active');
            $table->string('note')->nullable();
            $table->timestamps();
        });

        // 2. Device Sessions (tracks remaining time per HWID)
        Schema::create('device_sessions', function (Blueprint $table) {
            $table->id();
            $table->string('hwid', 128)->unique();
            $table->bigInteger('remaining_seconds')->default(7200); // 2 hours default free trial
            $table->timestamp('last_synced_at')->nullable();
            $table->timestamps();
        });

        // 3. Devices (Hardware registration, VIP & Blocklist)
        Schema::create('devices', function (Blueprint $table) {
            $table->id();
            $table->string('hwid', 128)->unique();
            $table->string('device_model', 100)->nullable();
            $table->string('os_version', 50)->nullable();
            $table->boolean('is_blocked')->default(false);
            $table->boolean('is_vip')->default(false);
            $table->timestamp('expires_at')->nullable();
            $table->string('last_ip', 64)->nullable();
            $table->timestamps();
        });

        // 4. Tutorials
        Schema::create('tutorials', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->text('description');
            $table->string('video_url')->nullable();
            $table->string('thumbnail_url')->nullable();
            $table->integer('step_order')->default(1);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        // 5. DNS Resolvers (SlowDNS)
        Schema::create('dns_resolvers', function (Blueprint $table) {
            $table->id();
            $table->string('operator_name', 100);
            $table->string('country_code', 10)->default('SA');
            $table->string('resolver_ip', 64);
            $table->boolean('is_working')->default(true);
            $table->integer('latency_ms')->default(25);
            $table->timestamps();
        });

        // 6. Custom User Servers (cloud backup for HWID)
        Schema::create('custom_servers', function (Blueprint $table) {
            $table->id();
            $table->string('hwid', 128)->index();
            $table->string('name', 100);
            $table->string('ip', 64);
            $table->integer('port')->default(443);
            $table->string('protocol', 50)->default('OPENVPN WS');
            $table->text('payload')->nullable();
            $table->string('sni')->nullable();
            $table->text('config_data')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('custom_servers');
        Schema::dropIfExists('dns_resolvers');
        Schema::dropIfExists('tutorials');
        Schema::dropIfExists('devices');
        Schema::dropIfExists('device_sessions');
        Schema::dropIfExists('vouchers');
    }
};
