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
        // 1. User Custom VPN Configurations
        Schema::create('custom_vpn_configurations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('device_hwid')->nullable()->index();
            $table->foreignId('vpn_server_id')->nullable()->constrained('servers')->nullOnDelete();
            
            $table->string('name')->default('My Custom Setup');
            $table->string('protocol')->default('http_direct'); // http_direct, http_proxy, openvpn_ws, ssh_ws, etc.
            $table->string('payload_mode')->default('normal'); // normal, split, direct
            $table->text('payload')->nullable();
            $table->string('server_dns_mode')->default('websocket'); // normal, websocket, ssl, direct, auto
            $table->string('url_host')->nullable();
            $table->string('request_method')->default('CONNECT'); // CONNECT, GET, POST, HEAD, PUT
            $table->string('injection_method')->default('normal'); // normal, front_inject, back_inject, split
            
            // Toggles and options
            $table->boolean('rotate_enabled')->default(false);
            $table->boolean('front_query_enabled')->default(false);
            $table->boolean('back_query_enabled')->default(false);
            $table->boolean('online_host_enabled')->default(true);
            $table->boolean('forward_host_enabled')->default(false);
            $table->boolean('reverse_proxy_enabled')->default(false);
            $table->boolean('keep_alive_enabled')->default(true);
            $table->boolean('user_agent_enabled')->default(true);
            $table->string('user_agent_value')->nullable();
            $table->boolean('referer_enabled')->default(false);
            $table->string('referer_value')->nullable();
            $table->boolean('raw_enabled')->default(false);
            $table->boolean('dual_connect_enabled')->default(false);
            $table->boolean('is_active')->default(false);

            $table->timestamps();
        });

        // 2. Custom VPN Proxies
        Schema::create('custom_vpn_proxies', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('device_hwid')->nullable()->index();
            $table->foreignId('custom_configuration_id')->nullable()->constrained('custom_vpn_configurations')->cascadeOnDelete();
            
            $table->string('proxy_type')->default('http'); // http, https, socks4, socks5
            $table->string('proxy_host');
            $table->unsignedInteger('proxy_port')->default(8080);
            $table->string('username')->nullable();
            $table->text('password')->nullable(); // Encrypted

            $table->timestamps();
        });

        // 3. Admin-managed Payload Templates
        Schema::create('custom_payload_templates', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('protocol')->default('HTTP');
            $table->string('payload_mode')->default('NORMAL');
            $table->string('request_method')->default('CONNECT');
            $table->string('injection_method')->default('NORMAL');
            $table->text('template');
            $table->json('supported_options')->nullable();
            $table->json('compatibility_rules')->nullable();
            $table->boolean('is_active')->default(true);

            $table->timestamps();
        });

        // 4. Server-wise Capabilities & Protocol Support
        Schema::create('vpn_server_capabilities', function (Blueprint $table) {
            $table->id();
            $table->foreignId('vpn_server_id')->constrained('servers')->cascadeOnDelete();
            $table->string('protocol'); // OPENVPN WS, SSH WS, etc.
            $table->string('transport')->default('websocket');
            $table->json('dns_modes')->nullable();
            $table->json('supported_ports')->nullable();
            $table->boolean('supports_payload')->default(true);
            $table->boolean('supports_websocket')->default(true);
            $table->boolean('supports_ssl')->default(true);
            $table->boolean('supports_proxy')->default(false);
            $table->boolean('supports_split')->default(false);
            $table->boolean('supports_dual_connect')->default(false);
            $table->boolean('is_active')->default(true);

            $table->timestamps();
        });

        // 5. Configuration Activity and Connection Testing Logs
        Schema::create('custom_configuration_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('device_hwid')->nullable()->index();
            $table->foreignId('configuration_id')->nullable()->constrained('custom_vpn_configurations')->nullOnDelete();
            
            $table->string('action'); // created, updated, tested, connected, error
            $table->string('status')->default('success'); // success, failed, warning
            $table->text('message');
            $table->json('metadata')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('custom_configuration_logs');
        Schema::dropIfExists('vpn_server_capabilities');
        Schema::dropIfExists('custom_payload_templates');
        Schema::dropIfExists('custom_vpn_proxies');
        Schema::dropIfExists('custom_vpn_configurations');
    }
};
