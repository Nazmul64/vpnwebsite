<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Server;
use App\Services\WorldCountriesCatalog;
use Illuminate\Http\JsonResponse;

class VlessServerApiController extends Controller
{
    /**
     * GET /api/v1/servers
     * Protected by VerifyAppSignature + throttle:30,1 (no Sanctum login required).
     * Returns strictly {"success": true, "payload": "<base64(iv + ciphertext)>"}.
     *
     * Dynamically exposes all 195 world countries to the mobile app:
     * - If a real active VPS exists in Admin Panel for that country_code, it routes to THAT real VPS automatically.
     * - Otherwise, it seamlessly routes behind the scenes through the primary active VPS (e.g. Germany).
     * Raw VPS IPs are never exposed.
     */
    public function index(): JsonResponse
    {
        $aesKey = (string) config('services.vpn_app.aes_key', '');
        if (strlen($aesKey) !== 32) {
            return response()->json([
                'success' => false,
                'message' => 'Server encryption key is not properly configured.',
            ], 500);
        }

        $realServers = Server::where('is_active', true)
            ->orderBy('sort_order', 'asc')
            ->orderBy('id', 'asc')
            ->get()
            ->filter(function (Server $s) {
                $host = trim((string) ($s->host ?: ''));
                $uuid = trim((string) ($s->uuid ?: ''));
                if ($host === '' || $uuid === '') {
                    return false;
                }
                // Defense-in-depth: never expose raw IPv4 VPS addresses
                if (filter_var($host, FILTER_VALIDATE_IP)) {
                    return false;
                }
                return true;
            })
            ->values();

        if ($realServers->isEmpty()) {
            $plaintext = json_encode(['servers' => []], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
            $iv = random_bytes(16);
            $ciphertext = openssl_encrypt((string) $plaintext, 'AES-256-CBC', $aesKey, OPENSSL_RAW_DATA, $iv);
            return response()->json([
                'success' => true,
                'payload' => base64_encode($iv . $ciphertext),
            ]);
        }

        // Primary fallback backbone VPS (auto_select -> Germany -> first active real server)
        $primaryServer = $realServers->firstWhere('is_auto_select', true)
            ?? $realServers->firstWhere('country_code', 'DE')
            ?? $realServers->first();

        // Index real servers by uppercase ISO country code
        $realByCountry = [];
        foreach ($realServers as $srv) {
            $cc = strtoupper(trim((string) ($srv->country_code ?: 'DE')));
            $realByCountry[$cc][] = $srv;
        }

        $output = [];
        $usedRealIds = [];

        foreach (WorldCountriesCatalog::all() as $index => $country) {
            $cc = $country['code'];
            $flag = WorldCountriesCatalog::flag($cc);

            if (!empty($realByCountry[$cc])) {
                // Country has one or more REAL VPS nodes in Admin Panel -> bind automatically!
                foreach ($realByCountry[$cc] as $nodeIndex => $realNode) {
                    $usedRealIds[$realNode->id] = true;
                    $rawName = (string) ($realNode->server_name ?: $realNode->name);
                    $cleanName = trim((string) preg_replace('/\s*-\s*[A-Za-z]{2,3}$/', '', $rawName));
                    if ($cleanName === '') {
                        $cleanName = $country['name'] . ($nodeIndex > 0 ? ' #' . ($nodeIndex + 1) : '');
                    }

                    $output[] = [
                        'id' => (int) $realNode->id,
                        'name' => $cleanName,
                        'country_code' => $cc,
                        'flag' => $realNode->flag_icon ?: $flag,
                        'protocol' => strtolower((string) ($realNode->protocol ?: 'vless')),
                        'vless_uri' => $realNode->buildVlessUri(),
                    ];
                }
            } else {
                // No dedicated VPS for this country yet -> route transparently through primary VPS (Germany)
                $output[] = [
                    'id' => 10000 + $index,
                    'name' => $country['name'],
                    'country_code' => $cc,
                    'flag' => $flag,
                    'protocol' => strtolower((string) ($primaryServer->protocol ?: 'vless')),
                    'vless_uri' => $this->buildRoutedVlessUri($primaryServer, $country['name']),
                ];
            }
        }

        // Include any extra real servers whose country_code wasn't in the 195 list
        foreach ($realServers as $srv) {
            if (!isset($usedRealIds[$srv->id])) {
                $cc = strtoupper(trim((string) ($srv->country_code ?: 'DE')));
                $output[] = [
                    'id' => (int) $srv->id,
                    'name' => (string) ($srv->server_name ?: $srv->name),
                    'country_code' => $cc,
                    'flag' => $srv->flag_icon ?: WorldCountriesCatalog::flag($cc),
                    'protocol' => strtolower((string) ($srv->protocol ?: 'vless')),
                    'vless_uri' => $srv->buildVlessUri(),
                ];
            }
        }

        $plaintext = json_encode(['servers' => $output], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
        if ($plaintext === false) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to encode server payload.',
            ], 500);
        }

        $iv = random_bytes(16);
        $ciphertext = openssl_encrypt($plaintext, 'AES-256-CBC', $aesKey, OPENSSL_RAW_DATA, $iv);
        if ($ciphertext === false) {
            return response()->json([
                'success' => false,
                'message' => 'Encryption failed.',
            ], 500);
        }

        return response()->json([
            'success' => true,
            'payload' => base64_encode($iv . $ciphertext),
        ]);
    }

    /**
     * Build VLESS URI using the primary VPS backend while labeling the remark with the selected country
     */
    private function buildRoutedVlessUri(Server $backbone, string $countryName): string
    {
        $baseUri = $backbone->buildVlessUri();
        $hashPos = strpos($baseUri, '#');
        $withoutRemark = $hashPos !== false ? substr($baseUri, 0, $hashPos) : $baseUri;
        return $withoutRemark . '#' . rawurlencode($countryName);
    }
}
