<?php

namespace App\Services;

use App\Models\Country;
use App\Models\Operator;
use App\Models\ConfigurationProvider;
use App\Models\VpnConfiguration;
use App\Models\PresetConfig;
use App\Models\ApiSyncLog;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;

class RemoteConfigurationProviderService
{
    /**
     * Detect country & operator based on MCC, MNC, Country ISO, Operator Name
     */
    public function detectNetwork(?string $countryIso, ?string $operatorName, ?string $mcc, ?string $mnc): array
    {
        $operator = null;
        if (!empty($mcc) && !empty($mnc)) {
            $operator = Operator::where('mcc', $mcc)
                ->where('mnc', $mnc)
                ->where('is_active', true)
                ->first();
        }

        if (!$operator && !empty($operatorName)) {
            $query = Operator::where('is_active', true);
            if (!empty($countryIso)) {
                $query->where('country_code', strtoupper($countryIso));
            }
            $operator = $query->where(function ($q) use ($operatorName) {
                $q->where('operator_name', 'LIKE', "%{$operatorName}%")
                  ->orWhere('operator_code', 'LIKE', "%{$operatorName}%");
            })->first();
        }

        $iso = $operator ? $operator->country_code : (!empty($countryIso) ? strtoupper($countryIso) : 'BD');
        $country = Country::where('iso_code', $iso)->first();

        return [
            'country_code' => $iso,
            'country_name' => $country ? $country->country_name : 'Global',
            'country_flag' => $country ? $country->flag : '🌐',
            'operator_name' => $operator ? $operator->operator_name : ($operatorName ?: 'Standard Mobile'),
            'mcc' => $operator ? $operator->mcc : $mcc,
            'mnc' => $operator ? $operator->mnc : $mnc,
            'is_identified' => ($operator !== null),
        ];
    }

    /**
     * Get Local Networks for detected country & operator
     */
    public function getLocalNetworks(string $countryCode, ?string $operatorName = null): array
    {
        $cacheKey = "local_networks_v2_{$countryCode}_" . md5($operatorName ?? 'all');
        return Cache::remember($cacheKey, 300, function () use ($countryCode, $operatorName) {
            $configs = [];

            // 1. Check preset_configs in database
            $presetConfigs = PresetConfig::where('country_code', $countryCode)
                ->where('is_active', true)
                ->where('is_local', true)
                ->orderBy('sort_order', 'asc')
                ->get();

            foreach ($presetConfigs as $p) {
                $configs[] = [
                    'id' => 'preset_' . $p->id,
                    'name' => $p->title,
                    'title' => $p->title,
                    'subtitle' => $p->subtitle,
                    'operator' => $p->operator_name ?: 'Mobile Network',
                    'operator_name' => $p->operator_name ?: 'Mobile Network',
                    'network_tag' => strtolower($p->operator_name ?: 'net') . ' [' . $p->country_code . ']',
                    'country_code' => $p->country_code,
                    'icon' => $p->icon ?: 'sim5g',
                    'protocol' => $p->target_protocol ?: 'OPENVPN',
                    'sni_host' => $p->sni_host_encrypted ?? '',
                    'payload' => $p->payload_encrypted ?? '',
                    'is_local' => true,
                    'is_custom' => false,
                ];
            }

            // 2. Check vpn_configurations in database
            $dbConfigs = VpnConfiguration::where('country_code', $countryCode)
                ->where('status', 'active')
                ->where('is_local', true)
                ->orderBy('sort_order', 'asc')
                ->get();

            foreach ($dbConfigs as $c) {
                $configs[] = [
                    'id' => 'vpn_cfg_' . $c->id,
                    'name' => $c->configuration_name,
                    'title' => $c->configuration_name,
                    'subtitle' => $c->subtitle ?: 'High-Speed Tunnel',
                    'operator' => $c->operator_name ?: 'Mobile Network',
                    'operator_name' => $c->operator_name ?: 'Mobile Network',
                    'network_tag' => strtolower($c->operator_name ?: 'net') . ' [' . $c->country_code . ']',
                    'country_code' => $c->country_code,
                    'icon' => 'sim5g',
                    'protocol' => $c->protocol,
                    'sni_host' => $c->sni_host ?? '',
                    'payload' => $c->payload ?? '',
                    'is_local' => true,
                    'is_custom' => false,
                ];
            }

            // 3. If no entries found in DB for this international country, dynamically generate standard provider templates on-the-fly!
            if (empty($configs)) {
                $configs = $this->generateDynamicCountryConfigs($countryCode, $operatorName, true);
            }

            // Sort: prioritize user's active operator at top
            if (!empty($operatorName)) {
                usort($configs, function ($a, $b) use ($operatorName) {
                    $aMatch = stripos($a['operator'], $operatorName) !== false;
                    $bMatch = stripos($b['operator'], $operatorName) !== false;
                    if ($aMatch && !$bMatch) return -1;
                    if (!$aMatch && $bMatch) return 1;
                    return 0;
                });
            }

            return $configs;
        });
    }

    /**
     * Get All Networks for Country / Global
     */
    public function getAllNetworks(?string $countryCode = null): array
    {
        $cacheKey = "all_networks_v2_" . ($countryCode ?? 'global');
        return Cache::remember($cacheKey, 300, function () use ($countryCode) {
            $configs = [];

            $query = PresetConfig::where('is_active', true)->orderBy('sort_order', 'asc');
            if (!empty($countryCode)) {
                $query->where(function ($q) use ($countryCode) {
                    $q->where('country_code', $countryCode)
                      ->orWhere('country_code', 'GLOBAL');
                });
            }
            $presets = $query->get();

            foreach ($presets as $p) {
                $configs[] = [
                    'id' => 'preset_' . $p->id,
                    'name' => $p->title,
                    'title' => $p->title,
                    'subtitle' => $p->subtitle,
                    'operator' => $p->operator_name ?: 'Mobile Network',
                    'operator_name' => $p->operator_name ?: 'Mobile Network',
                    'network_tag' => strtolower($p->operator_name ?: 'net') . ' [' . $p->country_code . ']',
                    'country_code' => $p->country_code,
                    'icon' => $p->icon ?: 'sim5g',
                    'protocol' => $p->target_protocol ?: 'OPENVPN',
                    'sni_host' => $p->sni_host_encrypted ?? '',
                    'payload' => $p->payload_encrypted ?? '',
                    'is_local' => (bool) $p->is_local,
                    'is_custom' => false,
                ];
            }

            if (!empty($countryCode)) {
                if (count($configs) <= 2) {
                    $dynamic = $this->generateDynamicCountryConfigs($countryCode, null, false);
                    $configs = array_merge($configs, $dynamic);
                }
            } else {
                // Global All Networks tab: include operators across ALL active countries worldwide
                $countries = Country::where('is_active', true)->get()->keyBy('iso_code');
                $operators = Operator::where('is_active', true)
                    ->orderBy('country_code', 'asc')
                    ->orderBy('id', 'asc')
                    ->get();

                foreach ($operators as $op) {
                    $iso = strtoupper($op->country_code);
                    $flag = $countries->get($iso)?->flag ?? '🌐';
                    $configs[] = [
                        'id' => "global_{$iso}_{$op->id}",
                        'name' => "{$flag} | {$op->operator_name} All Pack Bypass",
                        'title' => "{$flag} | {$op->operator_name} All Pack Bypass",
                        'subtitle' => 'Working | Direct / WebSocket VIP',
                        'operator' => $op->operator_name,
                        'operator_name' => $op->operator_name,
                        'network_tag' => strtolower($op->operator_name) . " [{$iso}]",
                        'country_code' => $iso,
                        'icon' => $op->logo ?: 'sim5g',
                        'protocol' => 'SSH_WS',
                        'sni_host' => '',
                        'payload' => '',
                        'is_local' => false,
                        'is_custom' => false,
                    ];
                }
            }

            return $configs;
        });
    }

    /**
     * Dynamically generates country configurations for any country worldwide
     */
    protected function generateDynamicCountryConfigs(string $countryCode, ?string $operatorName, bool $localOnly): array
    {
        $country = Country::where('iso_code', $countryCode)->first();
        $flag = $country ? $country->flag : '🌐';
        $countryName = $country ? $country->country_name : $countryCode;

        $operators = Operator::where('country_code', $countryCode)->where('is_active', true)->get();
        $list = [];

        if ($operators->isNotEmpty()) {
            foreach ($operators as $idx => $op) {
                $list[] = [
                    'id' => "dyn_{$countryCode}_{$op->id}_allpack",
                    'name' => "{$flag} | {$op->operator_name} All Pack Bypass",
                    'title' => "{$flag} | {$op->operator_name} All Pack Bypass",
                    'subtitle' => 'High Speed Direct Tunnel • Low Ping',
                    'operator' => $op->operator_name,
                    'operator_name' => $op->operator_name,
                    'network_tag' => strtolower($op->operator_name) . " [{$countryCode}]",
                    'country_code' => $countryCode,
                    'icon' => $op->logo ?: 'sim5g',
                    'protocol' => 'OPENVPN',
                    'is_local' => true,
                    'is_custom' => false,
                ];

                $list[] = [
                    'id' => "dyn_{$countryCode}_{$op->id}_ws",
                    'name' => "{$flag} | {$op->operator_name} WebSocket VIP",
                    'title' => "{$flag} | {$op->operator_name} WebSocket VIP",
                    'subtitle' => 'HTTP 101 WS Upgrade • Zero Credit',
                    'operator' => $op->operator_name,
                    'operator_name' => $op->operator_name,
                    'network_tag' => strtolower($op->operator_name) . " [{$countryCode}]",
                    'country_code' => $countryCode,
                    'icon' => $op->logo ?: 'sim5g',
                    'protocol' => 'SSH_WS',
                    'is_local' => true,
                    'is_custom' => false,
                ];
            }
        } else {
            $opName = $operatorName ?: "Mobile {$countryName}";
            $list[] = [
                'id' => "dyn_{$countryCode}_universal_bypass",
                'name' => "{$flag} | {$opName} All Pack Bypass",
                'title' => "{$flag} | {$opName} All Pack Bypass",
                'subtitle' => 'Fast Tunnel Bypass • Unlimited Browsing',
                'operator' => $opName,
                'operator_name' => $opName,
                'network_tag' => strtolower($opName) . " [{$countryCode}]",
                'country_code' => $countryCode,
                'icon' => 'globe',
                'protocol' => 'OPENVPN',
                'is_local' => true,
                'is_custom' => false,
            ];
            $list[] = [
                'id' => "dyn_{$countryCode}_universal_ws",
                'name' => "{$flag} | {$opName} SSH WebSocket VIP",
                'title' => "{$flag} | {$opName} SSH WebSocket VIP",
                'subtitle' => 'Cloud CDN WebSocket • High Speed',
                'operator' => $opName,
                'operator_name' => $opName,
                'network_tag' => strtolower($opName) . " [{$countryCode}]",
                'country_code' => $countryCode,
                'icon' => 'sim5g',
                'protocol' => 'SSH_WS',
                'is_local' => true,
                'is_custom' => false,
            ];
        }

        return $list;
    }

    /**
     * Sync from remote configuration provider
     */
    public function syncFromRemoteProvider(?int $providerId = null): array
    {
        $provider = $providerId ? ConfigurationProvider::find($providerId) : ConfigurationProvider::where('status', 'active')->first();
        if (!$provider || empty($provider->api_url)) {
            return [
                'success' => false,
                'message' => 'No active remote configuration provider configured.',
            ];
        }

        try {
            // Attempt remote provider request with timeout
            $response = Http::timeout(5)
                ->withHeaders([
                    'Accept' => 'application/json',
                    'X-API-KEY' => $provider->api_key,
                ])
                ->get($provider->api_url);

            if ($response->successful()) {
                $data = $response->json();
                $count = 0;
                if (!empty($data['configurations']) && is_array($data['configurations'])) {
                    foreach ($data['configurations'] as $cfg) {
                        VpnConfiguration::updateOrCreate(
                            [
                                'provider_id' => $provider->id,
                                'configuration_reference' => $cfg['reference'] ?? $cfg['id'] ?? md5($cfg['name']),
                            ],
                            [
                                'configuration_name' => $cfg['name'] ?? 'Remote Tunnel Config',
                                'subtitle' => $cfg['subtitle'] ?? 'Remote Provider Sync',
                                'country_code' => strtoupper($cfg['country_code'] ?? 'GLOBAL'),
                                'operator_name' => $cfg['operator'] ?? null,
                                'protocol' => $cfg['protocol'] ?? 'OPENVPN',
                                'payload_data' => $cfg['payload'] ?? null,
                                'sni_host' => $cfg['sni'] ?? null,
                                'proxy_host' => $cfg['proxy_host'] ?? null,
                                'proxy_port' => $cfg['proxy_port'] ?? 80,
                                'status' => 'active',
                                'last_verified_at' => now(),
                            ]
                        );
                        $count++;
                    }
                }

                $provider->update([
                    'cached_configs_count' => $count,
                    'last_synced_at' => now(),
                    'status' => 'active',
                ]);

                ApiSyncLog::create([
                    'provider_id' => $provider->id,
                    'sync_type' => 'manual',
                    'status' => 'success',
                    'response_summary' => "Successfully synced {$count} configurations from {$provider->provider_name}",
                    'synced_at' => now(),
                ]);

                // Clear cache so users get new configs immediately
                Cache::flush();

                return [
                    'success' => true,
                    'count' => $count,
                    'message' => "Successfully synced {$count} configurations.",
                ];
            } else {
                throw new \Exception("Remote provider responded with HTTP status " . $response->status());
            }
        } catch (\Throwable $e) {
            ApiSyncLog::create([
                'provider_id' => $provider->id,
                'sync_type' => 'manual',
                'status' => 'failed',
                'response_summary' => 'Sync failed: ' . $e->getMessage() . '. Falling back to cached and local repositories.',
                'synced_at' => now(),
            ]);

            return [
                'success' => false,
                'message' => 'Remote provider unreachable. System is operating seamlessly with cached configurations.',
                'error' => $e->getMessage(),
            ];
        }
    }
}
