<?php

namespace Database\Seeders;

use App\Models\Server;
use Illuminate\Database\Seeder;

class VlessServerSeeder extends Seeder
{
    public function run(): void
    {
        // Remove legacy raw-IP placeholder entries so the raw VPS IP is never leaked via API
        Server::where('ip_address', '89.116.28.187')->delete();

        Server::updateOrCreate(
            ['host' => 'de.mktunnelvpn.xyz'],
            [
                'name' => 'Germany - DE',
                'server_name' => 'Germany - DE',
                'country' => 'Germany',
                'country_code' => 'DE',
                'flag_icon' => '🇩🇪',
                'protocol' => 'vless',
                'protocol_category' => 'V2RAY',
                'mode_type' => 'V2RAY',
                'badge_label' => 'VIP',
                'sub_label' => 'Ultra Fast',
                'host' => 'de.mktunnelvpn.xyz',
                'host_ip' => 'de.mktunnelvpn.xyz',
                'ip_address' => 'de.mktunnelvpn.xyz',
                'domain' => 'mktunnelvpn.xyz',
                'hostname' => 'de',
                'port' => 443,
                'wss_port' => 443,
                'uuid' => '9bc6973e-70ff-494f-85d1-b89e0883a97f',
                'ws_path' => '/mktunnel',
                'sni' => 'de.mktunnelvpn.xyz',
                'security' => 'tls',
                'status' => 'online',
                'is_active' => true,
                'is_auto_select' => true,
                'is_auto_eligible' => true,
                'sort_order' => 1,
                'last_checked_at' => now(),
            ]
        );
    }
}
