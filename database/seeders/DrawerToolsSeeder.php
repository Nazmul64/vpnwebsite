<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Voucher;
use App\Models\Tutorial;
use App\Models\DnsResolver;

class DrawerToolsSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Initial Vouchers
        $vouchers = [
            ['code' => 'XJ-VIP-2026', 'duration_minutes' => 43200, 'max_uses' => 100, 'note' => 'VIP 30-Day Promo Voucher'],
            ['code' => 'XJ-BONUS-2HRS', 'duration_minutes' => 120, 'max_uses' => 1000, 'note' => '2-Hour Free Time Booster'],
            ['code' => 'XJ-WEEK-PASS', 'duration_minutes' => 10080, 'max_uses' => 50, 'note' => '7-Day Unlimited Pass'],
            ['code' => 'XJ-TEST-FREE', 'duration_minutes' => 360, 'max_uses' => 500, 'note' => '6-Hour Test Voucher'],
        ];

        foreach ($vouchers as $v) {
            Voucher::firstOrCreate(['code' => $v['code']], [
                'duration_minutes' => $v['duration_minutes'],
                'max_uses' => $v['max_uses'],
                'used_count' => 0,
                'status' => 'active',
                'expires_at' => now()->addDays(90),
                'note' => $v['note'],
            ]);
        }

        // 2. Tutorials
        $tutorials = [
            [
                'step_order' => 1,
                'title' => 'Connecting to Mobily FreeNet in Saudi Arabia',
                'description' => 'Select "KSA | Mobily FreeNet" from the network selector modal. Ensure your SIM has zero balance or active social pack. Tap START to initiate WebSocket handshake.',
                'video_url' => 'https://www.youtube.com/watch?v=dQw4w9WgXcQ',
                'thumbnail_url' => 'https://images.unsplash.com/photo-1544197150-b99a580bb7a8?w=500',
                'is_active' => true,
            ],
            [
                'step_order' => 2,
                'title' => 'STC Sawa V2ray High Speed Tunneling',
                'description' => 'For STC subscribers, switch to STC-Sawa FreeNet V2ray payload. Choose Port 443 with TLS enabled. Tap START and watch the technical logs in the LOGS tab.',
                'video_url' => 'https://www.youtube.com/watch?v=dQw4w9WgXcQ',
                'thumbnail_url' => 'https://images.unsplash.com/photo-1526374965328-7f61d4dc18c5?w=500',
                'is_active' => true,
            ],
            [
                'step_order' => 3,
                'title' => 'How to Earn Unlimited Free Time with Rewarded Ads',
                'description' => 'Tap "Add 2hrs" under the countdown timer to watch an official Google AdMob video. Each completed video adds +120 minutes of high-speed browsing time immediately.',
                'video_url' => 'https://www.youtube.com/watch?v=dQw4w9WgXcQ',
                'thumbnail_url' => 'https://images.unsplash.com/photo-1550751827-4bd374c3f58b?w=500',
                'is_active' => true,
            ],
            [
                'step_order' => 4,
                'title' => 'Using SlowDNS when SIM has Zero Internet',
                'description' => 'If direct IP or SNI is blocked by the operator, use the SlowDns Checker from navigation drawer to select a responsive UDP port 53 DNS resolver.',
                'video_url' => 'https://www.youtube.com/watch?v=dQw4w9WgXcQ',
                'thumbnail_url' => 'https://images.unsplash.com/photo-1518770660439-4636190af475?w=500',
                'is_active' => true,
            ],
        ];

        foreach ($tutorials as $t) {
            Tutorial::firstOrCreate(['title' => $t['title']], $t);
        }

        // 3. SlowDNS Resolvers
        $resolvers = [
            ['operator_name' => 'Mobily SA', 'country_code' => 'SA', 'resolver_ip' => '8.8.8.8', 'latency_ms' => 18],
            ['operator_name' => 'Mobily SA (Fallback)', 'country_code' => 'SA', 'resolver_ip' => '1.1.1.1', 'latency_ms' => 22],
            ['operator_name' => 'STC Saudi Telecom', 'country_code' => 'SA', 'resolver_ip' => '212.118.128.1', 'latency_ms' => 15],
            ['operator_name' => 'STC Secondary', 'country_code' => 'SA', 'resolver_ip' => '212.118.130.1', 'latency_ms' => 19],
            ['operator_name' => 'Zain KSA', 'country_code' => 'SA', 'resolver_ip' => '9.9.9.9', 'latency_ms' => 25],
            ['operator_name' => 'Etisalat UAE', 'country_code' => 'AE', 'resolver_ip' => '195.229.241.222', 'latency_ms' => 28],
            ['operator_name' => 'Ethio Telecom ET', 'country_code' => 'ET', 'resolver_ip' => '213.55.96.148', 'latency_ms' => 35],
            ['operator_name' => 'Ethio Telecom Secondary', 'country_code' => 'ET', 'resolver_ip' => '213.55.96.166', 'latency_ms' => 39],
            ['operator_name' => 'Yemen Mobile SlowDNS', 'country_code' => 'YE', 'resolver_ip' => '195.94.15.10', 'latency_ms' => 42],
            ['operator_name' => 'MK Direct UDP 53 (Recommended)', 'country_code' => 'GLOBAL', 'resolver_ip' => '89.116.28.187', 'latency_ms' => 20],
            ['operator_name' => 'Grameenphone BD', 'country_code' => 'BD', 'resolver_ip' => '103.230.104.2', 'latency_ms' => 30],
            ['operator_name' => 'Banglalink BD', 'country_code' => 'BD', 'resolver_ip' => '202.134.195.2', 'latency_ms' => 32],
            ['operator_name' => 'Cloudflare Fast Anycast', 'country_code' => 'GLOBAL', 'resolver_ip' => '1.0.0.1', 'latency_ms' => 12],
            ['operator_name' => 'Google Public DNS', 'country_code' => 'GLOBAL', 'resolver_ip' => '8.8.4.4', 'latency_ms' => 14],
        ];

        foreach ($resolvers as $r) {
            DnsResolver::firstOrCreate(['resolver_ip' => $r['resolver_ip']], $r);
        }
    }
}
