<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Server;
use App\Models\VpnServerCapability;
use App\Models\CustomPayloadTemplate;

class CustomSetupSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 1. Seed Contabo Server Capabilities
        $contabo = Server::where('ip_address', '89.116.28.187')->first();
        if ($contabo) {
            VpnServerCapability::updateOrCreate(
                ['vpn_server_id' => $contabo->id, 'protocol' => 'OPENVPN WS'],
                [
                    'transport' => 'websocket',
                    'dns_modes' => ['websocket', 'normal', 'auto'],
                    'supported_ports' => [443, 80, 8080, 1194],
                    'supports_payload' => true,
                    'supports_websocket' => true,
                    'supports_ssl' => true,
                    'supports_proxy' => true,
                    'supports_split' => true,
                    'supports_dual_connect' => false,
                    'is_active' => true,
                ]
            );
        }

        // 2. Seed Default Admin-Managed Payload Templates matching user's spec
        $templates = [
            [
                'name' => 'WebSocket Normal Direct',
                'protocol' => 'HTTP',
                'payload_mode' => 'NORMAL',
                'request_method' => 'GET',
                'injection_method' => 'NORMAL',
                'template' => "GET / HTTP/1.1[crlf]Host: [host][crlf]Upgrade: websocket[crlf]Connection: Upgrade[crlf][crlf]",
                'supported_options' => ['keep_alive' => true, 'online_host' => true],
            ],
            [
                'name' => 'HTTP Connect Bug Host',
                'protocol' => 'HTTP',
                'payload_mode' => 'NORMAL',
                'request_method' => 'CONNECT',
                'injection_method' => 'NORMAL',
                'template' => "CONNECT [host_port] HTTP/1.1[crlf]Host: [host][crlf]X-Online-Host: [host][crlf]Connection: Keep-Alive[crlf][crlf]",
                'supported_options' => ['online_host' => true, 'keep_alive' => true, 'user_agent' => true],
            ],
            [
                'name' => 'Front Inject WebSocket',
                'protocol' => 'HTTP',
                'payload_mode' => 'NORMAL',
                'request_method' => 'GET',
                'injection_method' => 'FRONT INJECT',
                'template' => "GET http://[host]/ [protocol][crlf][crlf]GET / HTTP/1.1[crlf]Host: [host][crlf]Upgrade: websocket[crlf][crlf]",
                'supported_options' => ['rotate' => true, 'forward_host' => true],
            ],
            [
                'name' => 'Split Mode Header Bypass',
                'protocol' => 'HTTP',
                'payload_mode' => 'SPLIT',
                'request_method' => 'CONNECT',
                'injection_method' => 'SPLIT',
                'template' => "CONNECT [host_port] HTTP/1.1[crlf]Host: [host][split]X-Online-Host: [host][crlf]Connection: Keep-Alive[crlf][crlf]",
                'supported_options' => ['online_host' => true, 'user_agent' => true],
            ],
        ];

        foreach ($templates as $tpl) {
            CustomPayloadTemplate::updateOrCreate(
                ['name' => $tpl['name']],
                $tpl
            );
        }
    }
}
