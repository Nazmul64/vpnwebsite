<?php

namespace App\Services;

class ConfigCryptService
{
    private static string $cipher = 'AES-256-CBC';

    private static function getSecretKey(): string
    {
        $appKey = config('app.key');
        if (str_starts_with($appKey, 'base64:')) {
            return substr(base64_decode(substr($appKey, 7)), 0, 32);
        }
        return hash('sha256', $appKey ?: 'XJ_TUNNEL_VPN_MASTER_SECRET_2026', true);
    }

    /**
     * Encrypt a custom VPN configuration with locks and expiry
     */
    public static function encryptConfig(array $data): string
    {
        $key = self::getSecretKey();
        $iv = openssl_random_pseudo_bytes(openssl_cipher_iv_length(self::$cipher));

        $payload = [
            'meta' => [
                'generator' => 'XJ Tunnel VPN Enterprise',
                'created_at' => now()->toIso8601String(),
                'note' => $data['note'] ?? 'Encrypted Tunnel Profile',
                'lock_payload' => (bool) ($data['lock_payload'] ?? false),
                'lock_server' => (bool) ($data['lock_server'] ?? false),
                'lock_hwid' => (bool) ($data['lock_hwid'] ?? false),
                'target_hwid' => $data['target_hwid'] ?? null,
                'expires_at' => $data['expires_at'] ?? null,
            ],
            'config' => $data['config'] ?? [],
        ];

        $jsonPayload = json_encode($payload, JSON_UNESCAPED_SLASHES);
        $encrypted = openssl_encrypt($jsonPayload, self::$cipher, $key, 0, $iv);

        // Package with IV and signature
        $export = [
            'magic' => 'XTUN2026',
            'iv' => base64_encode($iv),
            'data' => $encrypted,
            'sig' => hash_hmac('sha256', $encrypted, $key),
        ];

        return 'XTUN::' . base64_encode(json_encode($export));
    }

    /**
     * Decrypt and validate configuration against HWID and expiry
     */
    public static function decryptConfig(string $encryptedString, ?string $currentHwid = null): array
    {
        if (str_starts_with($encryptedString, 'XTUN::')) {
            $encryptedString = substr($encryptedString, 6);
        }

        $decodedJson = base64_decode($encryptedString);
        if (!$decodedJson) {
            throw new \Exception('Invalid encrypted configuration format.');
        }

        $packet = json_decode($decodedJson, true);
        if (!$packet || !isset($packet['iv'], $packet['data'], $packet['sig'])) {
            throw new \Exception('Corrupted or invalid configuration file packet.');
        }

        $key = self::getSecretKey();
        $expectedSig = hash_hmac('sha256', $packet['data'], $key);
        if (!hash_equals($expectedSig, $packet['sig'])) {
            throw new \Exception('Security verification failed: File signature does not match.');
        }

        $iv = base64_decode($packet['iv']);
        $decryptedJson = openssl_decrypt($packet['data'], self::$cipher, $key, 0, $iv);
        if ($decryptedJson === false) {
            throw new \Exception('Failed to decrypt configuration data.');
        }

        $payload = json_decode($decryptedJson, true);
        if (!$payload || !isset($payload['meta'], $payload['config'])) {
            throw new \Exception('Malformed decrypted payload.');
        }

        $meta = $payload['meta'];

        // 1. Expiry Check
        if (!empty($meta['expires_at'])) {
            $expiry = \Carbon\Carbon::parse($meta['expires_at']);
            if ($expiry->isPast()) {
                throw new \Exception("This configuration expired on {$expiry->toFormattedDateString()}.");
            }
        }

        // 2. HWID Lock Check
        if (!empty($meta['lock_hwid']) && !empty($meta['target_hwid'])) {
            if (!$currentHwid || trim($currentHwid) !== trim($meta['target_hwid'])) {
                throw new \Exception("HWID Mismatch: This configuration is locked to another device.");
            }
        }

        return [
            'meta' => $meta,
            'config' => $payload['config'],
        ];
    }
}
