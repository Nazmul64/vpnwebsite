<?php

namespace App\Services;

class PayloadGeneratorService
{
    /**
     * Generate payload string using structured templates and parameter injection
     */
    public function generate(array $params): array
    {
        $mode = strtoupper($params['payload_mode'] ?? 'NORMAL'); // NORMAL, SPLIT, DIRECT
        $method = strtoupper($params['request_method'] ?? 'CONNECT'); // CONNECT, GET, POST, HEAD, PUT
        $injection = strtoupper($params['injection_method'] ?? 'NORMAL'); // NORMAL, FRONT INJECT, BACK INJECT, SPLIT
        $host = trim($params['url_host'] ?? 'mobily.com.sa');
        if (empty($host)) {
            $host = 'mobily.com.sa';
        }

        $queryMethod = strtoupper($params['query_method'] ?? 'NORMAL'); // NORMAL, FRONT QUERY, BACK QUERY
        $rotate = !empty($params['rotate_enabled']);
        $onlineHost = !empty($params['online_host_enabled'] ?? true);
        $forwardHost = !empty($params['forward_host_enabled']);
        $reverseProxy = !empty($params['reverse_proxy_enabled']);
        $keepAlive = !empty($params['keep_alive_enabled'] ?? true);
        $userAgent = !empty($params['user_agent_enabled'] ?? true);
        $uaValue = $params['user_agent_value'] ?? '[ua]';
        $referer = !empty($params['referer_enabled']);
        $refererValue = $params['referer_value'] ?? "http://{$host}/";
        $raw = !empty($params['raw_enabled']);
        $dualConnect = !empty($params['dual_connect_enabled']);

        // Format query parameter host targeting
        $hostTarget = '[host_port]';
        if ($queryMethod === 'FRONT QUERY' || !empty($params['front_query_enabled'])) {
            $hostTarget = "{$host}@[host_port]";
        } elseif ($queryMethod === 'BACK QUERY' || !empty($params['back_query_enabled'])) {
            $hostTarget = "[host_port]@{$host}";
        }

        // RAW Mode
        if ($raw) {
            $rawPayload = "{$method} {$hostTarget} [protocol][crlf]Host: {$host}[crlf][crlf]";
            return [
                'success' => true,
                'payload' => $rawPayload,
                'payload_mode' => 'raw',
                'method' => $method,
                'host' => $host,
                'valid' => true,
            ];
        }

        $lines = [];

        // Front Inject
        if ($injection === 'FRONT INJECT') {
            $lines[] = "GET http://{$host}/ [protocol][crlf][crlf]";
        }

        // Main Request Line
        $lines[] = "{$method} {$hostTarget} [protocol][crlf]";
        $lines[] = "Host: {$host}[crlf]";

        if ($onlineHost) {
            $lines[] = "X-Online-Host: {$host}[crlf]";
        }
        if ($forwardHost) {
            $lines[] = "X-Forward-Host: {$host}[crlf]";
        }
        if ($reverseProxy) {
            $lines[] = "X-Forwarded-For: 127.0.0.1[crlf]";
        }
        if ($keepAlive) {
            $lines[] = "Connection: Keep-Alive[crlf]";
        }
        if ($userAgent) {
            $lines[] = "User-Agent: {$uaValue}[crlf]";
        }
        if ($referer) {
            $lines[] = "Referer: {$refererValue}[crlf]";
        }
        if ($rotate) {
            $lines[] = "X-Rotate: enabled[crlf]";
        }
        if ($dualConnect) {
            $lines[] = "X-Dual-Connect: true[crlf]";
        }

        if ($mode === 'SPLIT' || $injection === 'SPLIT') {
            $lines[] = "[split]";
        }

        $lines[] = "[crlf]";

        // Back Inject
        if ($injection === 'BACK INJECT') {
            $lines[] = "GET http://{$host}/ [protocol][crlf][crlf]";
        }

        $generated = implode('', $lines);

        return [
            'success' => true,
            'payload' => $generated,
            'payload_mode' => strtolower($mode),
            'method' => $method,
            'injection' => $injection,
            'host' => $host,
            'valid' => true,
        ];
    }

    /**
     * Render final payload by replacing placeholders with runtime server details
     */
    public function render(string $template, string $targetHost, int $targetPort = 443, string $protocol = 'HTTP/1.1'): string
    {
        $replacements = [
            '[host]' => $targetHost,
            '[port]' => (string) $targetPort,
            '[host_port]' => "{$targetHost}:{$targetPort}",
            '[real_host]' => $targetHost,
            '[protocol]' => $protocol,
            '[crlf]' => "\r\n",
            '[split]' => "\r\n[split]\r\n",
            '[ua]' => 'Mozilla/5.0 (Linux; Android 14; Mobile) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/124.0.0.0 Mobile Safari/537.36',
        ];

        return str_replace(array_keys($replacements), array_values($replacements), $template);
    }

    /**
     * Validate structure of a custom payload
     */
    public function validatePayload(string $payload): array
    {
        $trimmed = trim($payload);
        if (empty($trimmed)) {
            return [
                'valid' => false,
                'message' => 'Payload cannot be empty.',
            ];
        }

        if (strlen($trimmed) > 4096) {
            return [
                'valid' => false,
                'message' => 'Payload size exceeds 4KB limit.',
            ];
        }

        $hasMethod = preg_match('/^(CONNECT|GET|POST|HEAD|PUT|OPTIONS|TRACE|DELETE)/i', $trimmed);
        if (!$hasMethod) {
            return [
                'valid' => false,
                'message' => 'Payload must begin with a recognized HTTP method (e.g. CONNECT, GET, POST).',
            ];
        }

        return [
            'valid' => true,
            'message' => 'Payload is valid and structured correctly.',
            'character_count' => strlen($trimmed),
        ];
    }
}
