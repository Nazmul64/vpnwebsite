<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class VerifyAppSignature
{
    private const MAX_CLOCK_SKEW_SECONDS = 300;

    public function handle(Request $request, Closure $next): Response
    {
        $timestamp = $request->header('X-App-Timestamp');
        $signature = $request->header('X-App-Signature');

        if (!is_string($timestamp) || !ctype_digit($timestamp) || !is_string($signature) || $signature === '') {
            return response()->json([
                'success' => false,
                'message' => 'Missing or malformed request signature headers.',
            ], 401);
        }

        if (abs(time() - (int) $timestamp) > self::MAX_CLOCK_SKEW_SECONDS) {
            return response()->json([
                'success' => false,
                'message' => 'Request timestamp expired.',
            ], 401);
        }

        $secret = (string) config('services.vpn_app.hmac_secret', '');
        if ($secret === '') {
            return response()->json([
                'success' => false,
                'message' => 'Server signature secret is not configured.',
            ], 500);
        }

        $expected = hash_hmac('sha256', $timestamp, $secret);
        if (!hash_equals($expected, strtolower(trim($signature)))) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid request signature.',
            ], 401);
        }

        return $next($request);
    }
}
