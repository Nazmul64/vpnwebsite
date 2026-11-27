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
        // 1. Admins
        Schema::create('admins', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('username')->unique();
            $table->string('email')->unique();
            $table->string('password');
            $table->string('role')->default('superadmin');
            $table->boolean('is_active')->default(true);
            $table->rememberToken();
            $table->timestamps();
        });

        // 2. Admin Login Logs
        Schema::create('admin_login_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('admin_id')->nullable()->constrained('admins')->nullOnDelete();
            $table->string('username')->nullable();
            $table->string('ip_address', 45)->nullable();
            $table->string('browser')->nullable();
            $table->string('os')->nullable();
            $table->string('status')->default('success'); // success, failed
            $table->timestamp('login_at')->useCurrent();
            $table->timestamp('logout_at')->nullable();
            $table->timestamps();
        });

        // 3. Servers
        Schema::create('servers', function (Blueprint $table) {
            $table->id();
            $table->string('name', 30);
            $table->string('ip_address', 45);
            $table->integer('ssh_port')->default(22);
            $table->string('ssh_username')->default('root');
            $table->text('ssh_password')->nullable();
            $table->string('ssh_auth_type')->default('password'); // password, key
            $table->longText('ssh_private_key')->nullable();
            $table->string('os')->default('ubuntu-22.04');
            $table->string('protocol')->default('OPENVPN WS');
            $table->string('country')->default('Saudi Arabia');
            $table->string('country_code', 5)->default('SA');
            $table->boolean('auto_dns')->default(false);
            $table->string('domain')->nullable();
            $table->string('hostname', 30)->nullable();
            $table->string('status')->default('offline'); // online, offline, installing, error
            $table->float('cpu_usage')->default(0);
            $table->float('ram_usage')->default(0);
            $table->float('disk_usage')->default(0);
            $table->unsignedBigInteger('bandwidth_usage')->default(0);
            $table->integer('active_users')->default(0);
            $table->timestamp('last_checked_at')->nullable();
            $table->timestamps();

            $table->index(['status', 'country_code']);
            $table->index('ip_address');
        });

        // 4. Server Install Jobs
        Schema::create('server_install_jobs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('server_id')->constrained('servers')->cascadeOnDelete();
            $table->string('job_uuid')->unique();
            $table->string('configuration_profile');
            $table->string('status')->default('pending'); // pending, connecting, validating, installing, configuring, dns_setup, testing, completed, failed, cancelled
            $table->string('current_task')->nullable();
            $table->integer('progress_percent')->default(0);
            $table->text('error_details')->nullable();
            $table->timestamp('started_at')->nullable();
            $table->timestamp('completed_at')->nullable();
            $table->timestamps();
        });

        // 5. Server Install Logs
        Schema::create('server_install_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('job_id')->constrained('server_install_jobs')->cascadeOnDelete();
            $table->foreignId('server_id')->nullable()->constrained('servers')->nullOnDelete();
            $table->string('stage')->default('General');
            $table->text('message');
            $table->string('level')->default('info'); // info, success, warning, error
            $table->timestamps();
        });

        // 6. Server Metrics
        Schema::create('server_metrics', function (Blueprint $table) {
            $table->id();
            $table->foreignId('server_id')->constrained('servers')->cascadeOnDelete();
            $table->float('cpu_percent')->default(0);
            $table->float('ram_percent')->default(0);
            $table->float('disk_percent')->default(0);
            $table->unsignedBigInteger('bandwidth_bytes')->default(0);
            $table->integer('active_connections')->default(0);
            $table->timestamp('recorded_at')->useCurrent();
            $table->timestamps();
        });

        // 7. Domains
        Schema::create('domains', function (Blueprint $table) {
            $table->id();
            $table->string('domain_name')->unique();
            $table->string('zone_id')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        // 8. Cloudflare Settings
        Schema::create('cloudflare_settings', function (Blueprint $table) {
            $table->id();
            $table->text('api_token')->nullable();
            $table->string('zone_id')->nullable();
            $table->string('default_domain')->nullable();
            $table->boolean('auto_sync')->default(true);
            $table->timestamps();
        });

        // 9. DNS Records
        Schema::create('dns_records', function (Blueprint $table) {
            $table->id();
            $table->foreignId('server_id')->nullable()->constrained('servers')->nullOnDelete();
            $table->string('domain');
            $table->string('hostname', 30);
            $table->string('fqdn');
            $table->string('ip_address', 45);
            $table->string('record_type')->default('A');
            $table->integer('ttl')->default(1);
            $table->boolean('proxied')->default(false);
            $table->string('cloudflare_record_id')->nullable();
            $table->string('status')->default('operational'); // operational, pending, resolving, not_resolved, error
            $table->timestamp('last_checked_at')->nullable();
            $table->timestamps();
        });

        // 10. Free Access VPN Credentials
        Schema::create('vpn_credentials', function (Blueprint $table) {
            $table->id();
            $table->string('slot_name')->unique(); // 'default', 'backup_1', 'backup_2'
            $table->string('display_label');
            $table->string('username');
            $table->string('password');
            $table->boolean('is_active')->default(true);
            $table->timestamp('keep_old_active_until')->nullable();
            $table->string('old_username')->nullable();
            $table->string('old_password')->nullable();
            $table->integer('version')->default(1);
            $table->unsignedBigInteger('usage_count')->default(0);
            $table->timestamp('last_rotated_at')->nullable();
            $table->timestamps();
        });

        // 11. Credential History
        Schema::create('credential_history', function (Blueprint $table) {
            $table->id();
            $table->foreignId('credential_id')->constrained('vpn_credentials')->cascadeOnDelete();
            $table->string('old_username')->nullable();
            $table->string('old_password')->nullable();
            $table->string('new_username');
            $table->string('new_password');
            $table->string('rotated_by')->nullable();
            $table->integer('keep_old_active_duration_minutes')->default(60);
            $table->timestamp('expires_at')->nullable();
            $table->timestamps();
        });

        // 12. App Remote Configuration
        Schema::create('app_configs', function (Blueprint $table) {
            $table->id();
            $table->string('app_name')->default('XJ Tunnel VPN');
            $table->string('app_version')->default('1.0.0');
            $table->string('min_version')->default('1.0.0');
            $table->string('latest_version')->default('1.0.0');
            $table->string('download_link')->nullable();
            $table->boolean('force_update')->default(false);
            $table->boolean('maintenance_mode')->default(false);
            $table->text('announcement')->nullable();
            $table->json('features_json')->nullable();
            $table->boolean('is_active')->default(true);
            $table->integer('version_number')->default(1);
            $table->timestamps();
        });

        // 13. App Config Versions
        Schema::create('app_config_versions', function (Blueprint $table) {
            $table->id();
            $table->integer('version_number');
            $table->json('config_payload_json');
            $table->string('change_description')->nullable();
            $table->string('updated_by')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamp('created_at')->useCurrent();
        });

        // 14. App Settings
        Schema::create('app_settings', function (Blueprint $table) {
            $table->id();
            $table->string('key')->unique();
            $table->text('value')->nullable();
            $table->string('group')->default('general'); // general, security, cloudflare, mobile
            $table->timestamps();
        });

        // 15. API Logs
        Schema::create('api_logs', function (Blueprint $table) {
            $table->id();
            $table->string('endpoint');
            $table->string('method', 10);
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->integer('status_code')->default(200);
            $table->float('response_time_ms')->default(0);
            $table->timestamp('created_at')->useCurrent();
        });

        // 16. System Logs
        Schema::create('system_logs', function (Blueprint $table) {
            $table->id();
            $table->string('category')->default('system'); // admin, vps, ssh, dns, api, system
            $table->string('level')->default('info'); // info, warning, error, success
            $table->text('message');
            $table->json('context_json')->nullable();
            $table->timestamp('created_at')->useCurrent();
        });

        // 17. Traffic Statistics
        Schema::create('traffic_statistics', function (Blueprint $table) {
            $table->id();
            $table->foreignId('server_id')->nullable()->constrained('servers')->nullOnDelete();
            $table->string('country_code', 5)->default('ALL');
            $table->unsignedBigInteger('upload_bytes')->default(0);
            $table->unsignedBigInteger('download_bytes')->default(0);
            $table->unsignedBigInteger('total_bytes')->default(0);
            $table->integer('active_sessions')->default(0);
            $table->date('recorded_date');
            $table->timestamps();

            $table->index(['recorded_date', 'country_code']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('traffic_statistics');
        Schema::dropIfExists('system_logs');
        Schema::dropIfExists('api_logs');
        Schema::dropIfExists('app_settings');
        Schema::dropIfExists('app_config_versions');
        Schema::dropIfExists('app_configs');
        Schema::dropIfExists('credential_history');
        Schema::dropIfExists('vpn_credentials');
        Schema::dropIfExists('dns_records');
        Schema::dropIfExists('cloudflare_settings');
        Schema::dropIfExists('domains');
        Schema::dropIfExists('server_metrics');
        Schema::dropIfExists('server_install_logs');
        Schema::dropIfExists('server_install_jobs');
        Schema::dropIfExists('servers');
        Schema::dropIfExists('admin_login_logs');
        Schema::dropIfExists('admins');
    }
};
