<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Server;
use Illuminate\Http\JsonResponse;

class VlessServerApiController extends Controller
{
    /**
     * GET /api/v1/servers
     * Protected by VerifyAppSignature + throttle:30,1 (no Sanctum login required).
     * Returns strictly {"success": true, "payload": "<base64(iv + ciphertext)>"}.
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

        $servers = Server::where('is_active', true)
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
            ->values()
            ->map(function (Server $s) {
                $code = strtoupper((string) ($s->country_code ?: 'DE'));
                $rawName = (string) ($s->server_name ?: $s->name);
                // Clean display name (e.g. "Germany - DE" -> "Germany")
                $cleanName = trim((string) preg_replace('/\s*-\s*[A-Za-z]{2,3}$/', '', $rawName));
                if ($cleanName === '') {
                    $cleanName = $rawName;
                }

                return [
                    'id' => (int) $s->id,
                    'name' => $cleanName,
                    'country_code' => $code,
                    'flag' => $s->flag_icon ?: $this->countryCodeToFlag($code),
                    'protocol' => strtolower((string) ($s->protocol ?: 'vless')),
                    'vless_uri' => $s->buildVlessUri(),
                ];
            });

        $plaintext = json_encode(['servers' => $servers], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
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

    private function countryCodeToFlag(string $code): string
    {
        $cc = strtoupper(trim($code));
        if (strlen($cc) !== 2 || !ctype_alpha($cc)) {
            return '🌐';
        }
        $first = mb_chr(0x1F1E6 + ord($cc[0]) - ord('A'), 'UTF-8');
        $second = mb_chr(0x1F1E6 + ord($cc[1]) - ord('A'), 'UTF-8');
        return $first . $second;
    }
}
