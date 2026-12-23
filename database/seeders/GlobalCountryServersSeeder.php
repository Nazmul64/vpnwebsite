<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Server;

class GlobalCountryServersSeeder extends Seeder
{
    public static function countries(): array
    {
        return [
            ['code' => 'DE', 'country' => 'Germany',        'name' => 'Germany - DE',        'flag' => '🇩🇪', 'sub' => 'Frankfurt • Ultra Fast', 'badge' => 'VIP'],
            ['code' => 'BD', 'country' => 'Bangladesh',     'name' => 'Bangladesh - BD',     'flag' => '🇧🇩', 'sub' => 'Dhaka • High Speed',     'badge' => 'FAST'],
            ['code' => 'IN', 'country' => 'India',          'name' => 'India - IN',          'flag' => '🇮🇳', 'sub' => 'Mumbai • Low Ping',      'badge' => 'FAST'],
            ['code' => 'PK', 'country' => 'Pakistan',       'name' => 'Pakistan - PK',       'flag' => '🇵🇰', 'sub' => 'Karachi • Stable',       'badge' => 'FAST'],
            ['code' => 'NP', 'country' => 'Nepal',          'name' => 'Nepal - NP',          'flag' => '🇳🇵', 'sub' => 'Kathmandu • Fast',       'badge' => 'FAST'],
            ['code' => 'ID', 'country' => 'Indonesia',      'name' => 'Indonesia - ID',      'flag' => '🇮🇩', 'sub' => 'Jakarta • Gaming',       'badge' => 'FAST'],
            ['code' => 'IT', 'country' => 'Italy',          'name' => 'Italy - IT',          'flag' => '🇮🇹', 'sub' => 'Milan • Ultra Fast',     'badge' => 'VIP'],
            ['code' => 'GB', 'country' => 'United Kingdom', 'name' => 'United Kingdom - UK', 'flag' => '🇬🇧', 'sub' => 'London • Ultra Fast',    'badge' => 'VIP'],
            ['code' => 'US', 'country' => 'United States',  'name' => 'United States - US',  'flag' => '🇺🇸', 'sub' => 'New York • Ultra Fast',  'badge' => 'VIP'],
            ['code' => 'TR', 'country' => 'Turkey',         'name' => 'Turkey - TR',         'flag' => '🇹🇷', 'sub' => 'Istanbul • High Speed',  'badge' => 'FAST'],
            ['code' => 'RU', 'country' => 'Russia',         'name' => 'Russia - RU',         'flag' => '🇷🇺', 'sub' => 'Moscow • Stable',        'badge' => 'FAST'],
            ['code' => 'CN', 'country' => 'China',          'name' => 'China - CN',          'flag' => '🇨🇳', 'sub' => 'Shanghai • Optimized',   'badge' => 'FAST'],
            ['code' => 'SA', 'country' => 'Saudi Arabia',   'name' => 'Saudi Arabia - SA',   'flag' => '🇸🇦', 'sub' => 'Riyadh • VIP Direct',    'badge' => 'VIP'],
            ['code' => 'AE', 'country' => 'Dubai (UAE)',    'name' => 'Dubai (UAE) - AE',    'flag' => '🇦🇪', 'sub' => 'Dubai • VIP Direct',     'badge' => 'VIP'],
            ['code' => 'SG', 'country' => 'Singapore',      'name' => 'Singapore - SG',      'flag' => '🇸🇬', 'sub' => 'Singapore • Low Ping',   'badge' => 'VIP'],
            ['code' => 'MY', 'country' => 'Malaysia',       'name' => 'Malaysia - MY',       'flag' => '🇲🇾', 'sub' => 'Kuala Lumpur • Fast',    'badge' => 'FAST'],
            ['code' => 'QA', 'country' => 'Qatar',          'name' => 'Qatar - QA',          'flag' => '🇶🇦', 'sub' => 'Doha • High Speed',      'badge' => 'VIP'],
            ['code' => 'OM', 'country' => 'Oman',           'name' => 'Oman - OM',           'flag' => '🇴🇲', 'sub' => 'Muscat • High Speed',    'badge' => 'FAST'],
            ['code' => 'KW', 'country' => 'Kuwait',         'name' => 'Kuwait - KW',         'flag' => '🇰🇼', 'sub' => 'Kuwait City • Fast',     'badge' => 'FAST'],
            ['code' => 'CA', 'country' => 'Canada',         'name' => 'Canada - CA',         'flag' => '🇨🇦', 'sub' => 'Toronto • Ultra Fast',   'badge' => 'VIP'],
            ['code' => 'FR', 'country' => 'France',         'name' => 'France - FR',         'flag' => '🇫🇷', 'sub' => 'Paris • Ultra Fast',     'badge' => 'VIP'],
            ['code' => 'NL', 'country' => 'Netherlands',    'name' => 'Netherlands - NL',    'flag' => '🇳🇱', 'sub' => 'Amsterdam • Ultra Fast', 'badge' => 'VIP'],
            ['code' => 'JP', 'country' => 'Japan',          'name' => 'Japan - JP',          'flag' => '🇯🇵', 'sub' => 'Tokyo • Low Ping',       'badge' => 'VIP'],
            ['code' => 'AU', 'country' => 'Australia',      'name' => 'Australia - AU',      'flag' => '🇦🇺', 'sub' => 'Sydney • High Speed',    'badge' => 'FAST'],
            ['code' => 'BR', 'country' => 'Brazil',         'name' => 'Brazil - BR',         'flag' => '🇧🇷', 'sub' => 'Sao Paulo • Fast',       'badge' => 'FAST'],
        ];
    }

    public function run(): void
    {
        // Use the live Germany VLESS backend node as the routing backbone for all virtual country nodes
        $backbone = Server::where('country_code', 'DE')->first();
        $host = $backbone?->host ?: 'de.mktunnelvpn.xyz';
        $port = (int) ($backbone?->port ?: 443);
        $uuid = $backbone?->uuid ?: '9bc6973e-70ff-494f-85d1-b89e0883a97f';
        $wsPath = $backbone?->ws_path ?: '/mktunnel';
        $sni = $backbone?->sni ?: $host;
        $security = $backbone?->security ?: 'tls';

        foreach (self::countries() as $index => $c) {
            Server::updateOrCreate(
                ['country_code' => $c['code']],
                [
                    'name' => $c['name'],
                    'server_name' => $c['name'],
                    'host' => $host,
                    'host_ip' => $host,
                    'ip_address' => $host,
                    'port' => $port,
                    'wss_port' => $port,
                    'uuid' => $uuid,
                    'ws_path' => $wsPath,
                    'sni' => $sni,
                    'security' => $security,
                    'protocol' => 'vless',
                    'protocol_category' => 'V2RAY',
                    'mode_type' => 'V2RAY',
                    'badge_label' => $c['badge'],
                    'sub_label' => $c['sub'],
                    'country' => $c['country'],
                    'country_code' => $c['code'],
                    'flag_icon' => $c['flag'],
                    'domain' => 'mktunnelvpn.xyz',
                    'hostname' => strtolower($c['code']),
                    'status' => 'online',
                    'is_active' => true,
                    'is_auto_select' => ($c['code'] === 'DE'),
                    'is_auto_eligible' => true,
                    'sort_order' => $index + 1,
                ]
            );
        }
    }
}
