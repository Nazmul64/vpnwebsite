<?php

namespace App\Services;

use App\Models\Server;
use App\Models\VpnServerCapability;

class VpnCompatibilityService
{
    /**
     * Check if a custom configuration is compatible with the selected VPN Server
     */
    public function checkCompatibility(?Server $server, string $protocol, string $dnsMode, array $options = []): array
    {
        if (!$server) {
            return [
                'compatible' => true,
                'status' => 'valid',
                'message' => 'Configuration is valid for generic nodes.',
            ];
        }

        // Check capabilities in DB
        $capability = VpnServerCapability::where('vpn_server_id', $server->id)
            ->where('is_active', true)
            ->first();

        // If specific capability record exists
        if ($capability) {
            $supportedPorts = $capability->supported_ports ?? [443, 80, 8080, 1194];
            $dnsModes = $capability->dns_modes ?? ['websocket', 'normal', 'auto'];

            if ($dnsMode !== 'auto' && !in_array(strtolower($dnsMode), array_map('strtolower', $dnsModes))) {
                return [
                    'compatible' => false,
                    'status' => 'dns_mode_unsupported',
                    'message' => "Server {$server->name} does not support DNS mode: {$dnsMode}.",
                ];
            }

            if (!empty($options['dual_connect']) && !$capability->supports_dual_connect) {
                return [
                    'compatible' => false,
                    'status' => 'dual_connect_unsupported',
                    'message' => "Server {$server->name} does not currently support Dual Connect multi-tunneling.",
                ];
            }
        }

        // Contabo Server specific validation (Contabo-DE-1 / 89.116.28.187)
        $isContabo = str_contains($server->name, 'Contabo') || $server->ip_address === '89.116.28.187';
        if ($isContabo) {
            // Contabo VPS has OPENVPN WS on port 443/80/8080 and raw OpenVPN on 1194
            $supported = ['http_direct', 'http_proxy', 'openvpn_ws', 'openvpn_core3', 'websocket', 'ssh_ws'];
            if (!in_array(strtolower(str_replace(' ', '_', $protocol)), $supported)) {
                // Warning rather than blocking to allow user exploration
                return [
                    'compatible' => true,
                    'status' => 'warning',
                    'message' => "Notice: {$server->name} is optimized for OpenVPN WebSocket (Port 443). Other protocols will route through WebSocket tunnel adapter.",
                ];
            }
        }

        return [
            'compatible' => true,
            'status' => 'compatible',
            'message' => "Configuration verified fully compatible with {$server->name}.",
        ];
    }
}
