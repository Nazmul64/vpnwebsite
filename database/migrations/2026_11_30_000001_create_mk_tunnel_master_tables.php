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
        // 1. app_settings (Global App & AdMob Configuration as per SRS 7.1)
        if (!Schema::hasTable('app_settings_master')) {
            Schema::create('app_settings_master', function (Blueprint $table) {
                $table->id();
                $table->string('config_version', 20)->default('1.2.93');
                $table->string('min_app_version', 20)->default('1.0.0');
                $table->integer('app_version_code')->default(1);
                $table->boolean('force_update')->default(false);
                $table->string('update_url', 255)->nullable();
                $table->integer('default_free_minutes')->default(60);
                $table->integer('initial_free_seconds')->default(3600);
                $table->integer('reward_ad_add_minutes')->default(300);
                $table->integer('reward_add_seconds')->default(18000);
                $table->string('aes_secret_key', 64)->default('MK_TUNNEL_AES_KEY_256_SECURE_2026');
                $table->text('encryption_key')->nullable();

                // AdMob IDs and individual switches
                $table->string('admob_app_id', 100)->nullable()->default('ca-app-pub-3940256099942544~3347511713');
                $table->string('admob_banner_id', 100)->nullable()->default('ca-app-pub-3940256099942544/6300978111');
                $table->string('admob_interstitial_id', 100)->nullable()->default('ca-app-pub-3940256099942544/1033173712');
                $table->string('admob_rewarded_id', 100)->nullable()->default('ca-app-pub-3940256099942544/5224354917');
                $table->string('admob_native_id', 100)->nullable()->default('ca-app-pub-3940256099942544/2247696110');
                $table->string('admob_app_open_id', 100)->nullable()->default('ca-app-pub-3940256099942544/9257390301');

                $table->string('admob_status', 20)->default('enabled'); // 'enabled', 'disabled'
                $table->boolean('admob_banner_enabled')->default(true);
                $table->boolean('admob_interstitial_enabled')->default(true);
                $table->boolean('admob_rewarded_enabled')->default(true);
                $table->boolean('admob_native_enabled')->default(true);
                $table->boolean('admob_app_open_enabled')->default(true);

                // START button ad delay requirement: 2 to 3 seconds delay before showing ad!
                $table->integer('ad_delay_seconds')->default(3);

                $table->string('telegram_channel_url', 255)->default('https://t.me/mktunnelvpn');
                $table->string('telegram_group_url', 255)->default('https://t.me/mktunnelgroup');
                $table->timestamps();
            });
        }

        // 2. preset_configs (Custom Setup OFF mode - SRS 7.3)
        if (!Schema::hasTable('preset_configs')) {
            Schema::create('preset_configs', function (Blueprint $table) {
                $table->id();
                $table->string('title', 100);
                $table->string('subtitle', 150)->nullable();
                $table->string('icon', 255)->nullable();
                $table->string('icon_url', 255)->nullable();
                $table->enum('required_mode', ['OVPN', 'SSH_WS', 'V2RAY'])->default('OVPN');
                $table->string('target_protocol', 30)->default('OPENVPN');
                $table->string('protocol_method', 50)->default('DIRECT');
                $table->enum('connection_mode', ['DIRECT', 'SSL', 'WS'])->default('DIRECT');
                $table->text('payload_encrypted')->nullable();
                $table->text('sni_host_encrypted')->nullable();
                $table->string('proxy_host', 150)->nullable();
                $table->string('proxy_ip', 150)->nullable();
                $table->integer('proxy_port')->nullable()->default(8080);
                $table->integer('sort_order')->default(0);
                $table->boolean('is_active')->default(true);
                $table->timestamps();
            });
        }

        // 3. server_dns_modes (SRS 7.4)
        if (!Schema::hasTable('server_dns_modes')) {
            Schema::create('server_dns_modes', function (Blueprint $table) {
                $table->id();
                $table->string('mode_name', 50); // WEBSOCKET, CLOUDFRONT, GCP, ALIBABA, MICROSOFT
                $table->string('target_cname_or_ip', 150)->nullable();
                $table->boolean('is_active')->default(true);
                $table->timestamps();
            });
        }

        // 4. device_users (SRS 7.5)
        if (!Schema::hasTable('device_users')) {
            Schema::create('device_users', function (Blueprint $table) {
                $table->id();
                $table->string('device_uuid', 100)->unique();
                $table->string('device_id', 100)->nullable();
                $table->string('device_model', 100)->nullable();
                $table->bigInteger('remaining_seconds')->default(3600);
                $table->integer('total_ads_watched')->default(0);
                $table->timestamp('last_active_at')->nullable();
                $table->timestamp('last_connected_at')->nullable();
                $table->boolean('is_blocked')->default(false);
                $table->boolean('is_banned')->default(false);
                $table->timestamps();
            });
        }

        // 5. voucher_logs (SRS 7.7)
        if (!Schema::hasTable('voucher_logs')) {
            Schema::create('voucher_logs', function (Blueprint $table) {
                $table->id();
                $table->foreignId('voucher_id')->constrained('vouchers')->cascadeOnDelete();
                $table->string('device_uuid', 100)->index();
                $table->timestamp('redeemed_at')->useCurrent();
                $table->timestamps();
            });
        }

        // 6. notifications (SRS 7.8)
        if (!Schema::hasTable('notifications')) {
            Schema::create('notifications', function (Blueprint $table) {
                $table->id();
                $table->string('title', 150);
                $table->text('message');
                $table->text('body')->nullable();
                $table->boolean('is_active')->default(true);
                $table->timestamps();
            });
        }

        // 7. Update servers table with SRS 7.2 columns
        Schema::table('servers', function (Blueprint $table) {
            if (!Schema::hasColumn('servers', 'server_name')) {
                $table->string('server_name', 100)->nullable()->after('name');
            }
            if (!Schema::hasColumn('servers', 'flag_icon')) {
                $table->string('flag_icon', 255)->nullable()->after('country_code');
            }
            if (!Schema::hasColumn('servers', 'host_ip')) {
                $table->string('host_ip', 150)->nullable()->after('ip_address');
            }
            if (!Schema::hasColumn('servers', 'protocol_category')) {
                $table->enum('protocol_category', ['OVPN', 'SSH_WS', 'V2RAY', 'SLOWDNS'])->default('OVPN')->after('protocol');
            }
            if (!Schema::hasColumn('servers', 'mode_type')) {
                $table->enum('mode_type', ['OVPN', 'SSH_WS', 'V2RAY', 'SLOWDNS'])->default('OVPN')->after('protocol_category');
            }
            if (!Schema::hasColumn('servers', 'badge_label')) {
                $table->string('badge_label', 20)->default('OVPN')->after('mode_type');
            }
            if (!Schema::hasColumn('servers', 'sub_label')) {
                $table->string('sub_label', 50)->nullable()->after('badge_label');
            }
            if (!Schema::hasColumn('servers', 'ws_port')) {
                $table->integer('ws_port')->default(80)->after('ssh_port');
            }
            if (!Schema::hasColumn('servers', 'wss_port')) {
                $table->integer('wss_port')->default(443)->after('ws_port');
            }
            if (!Schema::hasColumn('servers', 'proxy_port')) {
                $table->integer('proxy_port')->default(3128)->after('wss_port');
            }
            if (!Schema::hasColumn('servers', 'udpgw_port')) {
                $table->integer('udpgw_port')->default(7300)->after('proxy_port');
            }
            if (!Schema::hasColumn('servers', 'ports_json')) {
                $table->json('ports_json')->nullable()->after('udpgw_port');
            }
            if (!Schema::hasColumn('servers', 'ovpn_config_encrypted')) {
                $table->longText('ovpn_config_encrypted')->nullable()->after('ports_json');
            }
            if (!Schema::hasColumn('servers', 'ovpn_cert_encrypted')) {
                $table->longText('ovpn_cert_encrypted')->nullable()->after('ovpn_config_encrypted');
            }
            if (!Schema::hasColumn('servers', 'v2ray_config_json')) {
                $table->json('v2ray_config_json')->nullable()->after('ovpn_cert_encrypted');
            }
            if (!Schema::hasColumn('servers', 'v2ray_config_encrypted')) {
                $table->longText('v2ray_config_encrypted')->nullable()->after('v2ray_config_json');
            }
            if (!Schema::hasColumn('servers', 'slowdns_pubkey')) {
                $table->string('slowdns_pubkey', 255)->nullable()->after('v2ray_config_encrypted');
            }
            if (!Schema::hasColumn('servers', 'slowdns_nameserver')) {
                $table->string('slowdns_nameserver', 150)->nullable()->after('slowdns_pubkey');
            }
            if (!Schema::hasColumn('servers', 'slowdns_ns')) {
                $table->string('slowdns_ns', 150)->nullable()->after('slowdns_nameserver');
            }
            if (!Schema::hasColumn('servers', 'auth_username')) {
                $table->text('auth_username')->nullable()->after('slowdns_ns');
            }
            if (!Schema::hasColumn('servers', 'auth_password')) {
                $table->text('auth_password')->nullable()->after('auth_username');
            }
            if (!Schema::hasColumn('servers', 'vpn_username')) {
                $table->text('vpn_username')->nullable()->after('auth_password');
            }
            if (!Schema::hasColumn('servers', 'vpn_password')) {
                $table->text('vpn_password')->nullable()->after('vpn_username');
            }
            if (!Schema::hasColumn('servers', 'is_auto_select')) {
                $table->boolean('is_auto_select')->default(false)->after('vpn_password');
            }
            if (!Schema::hasColumn('servers', 'is_auto_eligible')) {
                $table->boolean('is_auto_eligible')->default(true)->after('is_auto_select');
            }
            if (!Schema::hasColumn('servers', 'load_percentage')) {
                $table->integer('load_percentage')->default(0)->after('is_auto_eligible');
            }
            if (!Schema::hasColumn('servers', 'sort_order')) {
                $table->integer('sort_order')->default(0)->after('load_percentage');
            }
            if (!Schema::hasColumn('servers', 'is_active')) {
                $table->boolean('is_active')->default(true)->after('sort_order');
            }
        });

        // 8. Update vouchers table with SRS 7.6 columns
        Schema::table('vouchers', function (Blueprint $table) {
            if (!Schema::hasColumn('vouchers', 'voucher_code')) {
                $table->string('voucher_code', 50)->nullable()->after('code');
            }
            if (!Schema::hasColumn('vouchers', 'add_seconds')) {
                $table->integer('add_seconds')->default(7200)->after('duration_minutes');
            }
            if (!Schema::hasColumn('vouchers', 'max_redemptions')) {
                $table->integer('max_redemptions')->default(1)->after('max_uses');
            }
            if (!Schema::hasColumn('vouchers', 'current_redemptions')) {
                $table->integer('current_redemptions')->default(0)->after('used_count');
            }
            if (!Schema::hasColumn('vouchers', 'is_active')) {
                $table->boolean('is_active')->default(true)->after('status');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('notifications');
        Schema::dropIfExists('voucher_logs');
        Schema::dropIfExists('device_users');
        Schema::dropIfExists('server_dns_modes');
        Schema::dropIfExists('preset_configs');
        Schema::dropIfExists('app_settings_master');
    }
};
