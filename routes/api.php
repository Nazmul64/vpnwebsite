<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\MobileApiController;
use App\Http\Controllers\Api\MkTunnelApiController;
use App\Http\Controllers\Api\DrawerApiController;
use App\Http\Controllers\Api\CustomSetupController;
use App\Http\Controllers\Api\GlobalNetworkApiController;
use App\Http\Controllers\Api\VlessServerApiController;
use App\Http\Middleware\LogApiRequests;

Route::middleware([LogApiRequests::class])->group(function () {
    // Standard /api/v1 prefix matching SRS Section 8
    Route::prefix('v1')->group(function () {
        // Production Encrypted VLESS Server Feed (HMAC + Timestamp + Rate Limit, no Sanctum)
        Route::get('/servers', [VlessServerApiController::class, 'index'])
            ->middleware(['throttle:30,1', 'verify.app.signature']);

        // 8.1 Device Registration & Handshake
        Route::post('/init', [MkTunnelApiController::class, 'init']);
        Route::post('/app/handshake', [MkTunnelApiController::class, 'init']);

        // 8.2 Configuration Sync (Complete Encrypted Configuration Download)
        Route::get('/config/sync', [MkTunnelApiController::class, 'syncConfig']);
        Route::get('/app/config', [MkTunnelApiController::class, 'syncConfig']);
        Route::get('/mobile/config', [MobileApiController::class, 'config']);
        Route::get('/mobile/servers', [MobileApiController::class, 'servers']);
        Route::get('/mobile/app-version', [MobileApiController::class, 'appVersion']);
        Route::get('/mobile/announcement', [MobileApiController::class, 'announcement']);
        Route::get('/mobile/status', [MobileApiController::class, 'status']);
        Route::post('/mobile/feedback', [MobileApiController::class, 'feedback']);

        // 8.3 Rewarded Ad Time Credit (+18,000 Seconds / 5 Hours)
        Route::post('/time/add-reward', [MkTunnelApiController::class, 'addReward']);
        Route::post('/time/reward-ad', [MkTunnelApiController::class, 'addReward']);
        Route::post('/voucher/add-ad-time', [MkTunnelApiController::class, 'addReward']);

        // 8.4 Voucher Redeem
        Route::post('/voucher/redeem', [MkTunnelApiController::class, 'redeemVoucher'])->middleware('throttle:30,1');
        Route::post('/time/redeem-voucher', [MkTunnelApiController::class, 'redeemVoucher'])->middleware('throttle:30,1');

        // 8.5 IP Address & Geo Information Checker
        Route::get('/ip-info', [MkTunnelApiController::class, 'ipInfo']);
        Route::get('/tools/ip-check', [MkTunnelApiController::class, 'ipInfo']);
        Route::get('/tools/ip-info', [MkTunnelApiController::class, 'ipInfo']);

        // 8.6 Notifications & Status
        Route::get('/notifications', [MkTunnelApiController::class, 'notifications']);
        Route::post('/app/heartbeat', [MkTunnelApiController::class, 'heartbeat']);
        Route::post('/vpn/connect', [MkTunnelApiController::class, 'vpnConnect']);
        Route::post('/vpn/disconnect', [MkTunnelApiController::class, 'vpnDisconnect']);
        Route::get('/server/status', [MkTunnelApiController::class, 'serverStatus']);
        Route::get('/app/version', [MobileApiController::class, 'appVersion']);

        // Global Dynamic Network Detection & Remote Configuration APIs (SRS Section 12)
        Route::get('/network/detect', [GlobalNetworkApiController::class, 'detectNetwork']);
        Route::get('/countries', [GlobalNetworkApiController::class, 'getCountries']);
        Route::get('/operators', [GlobalNetworkApiController::class, 'getOperators']);
        Route::get('/networks/local', [GlobalNetworkApiController::class, 'getLocalNetworks']);
        Route::get('/networks/all', [GlobalNetworkApiController::class, 'getAllNetworks']);
        Route::get('/configurations', [GlobalNetworkApiController::class, 'getAllNetworks']);
        Route::get('/providers/status', [GlobalNetworkApiController::class, 'getProvidersStatus']);
        Route::post('/providers/sync', [GlobalNetworkApiController::class, 'syncProviders']);

        // Drawer & Diagnostic Tools
        Route::post('/tools/test-server', [DrawerApiController::class, 'testServer'])->middleware('throttle:20,1');
        Route::post('/user/custom-servers', [DrawerApiController::class, 'saveCustomServer']);
        Route::get('/user/custom-servers', [DrawerApiController::class, 'listCustomServers']);
        Route::post('/config/encrypt', [DrawerApiController::class, 'encryptConfig']);
        Route::post('/config/decrypt', [DrawerApiController::class, 'decryptConfig']);
        Route::post('/device/register', [DrawerApiController::class, 'registerDevice']);
        Route::get('/tutorials', [DrawerApiController::class, 'getTutorials']);
        Route::post('/tools/hostname-lookup', [DrawerApiController::class, 'hostnameLookup'])->middleware('throttle:20,1');
        Route::get('/tools/slowdns-list', [DrawerApiController::class, 'getSlowDnsList']);
        Route::get('/tools/ip-hunter-presets', [DrawerApiController::class, 'getIpHunterPresets']);
        Route::get('/settings/protocols', [DrawerApiController::class, 'getProtocolSettings']);
        Route::get('/settings/theme', [DrawerApiController::class, 'getThemeSettings']);

        // Custom Setup & Dynamic Payload Generator Module
        Route::prefix('custom-setup')->group(function () {
            Route::get('/options', [CustomSetupController::class, 'getOptions']);
            Route::get('/configurations', [CustomSetupController::class, 'listConfigurations']);
            Route::post('/configurations', [CustomSetupController::class, 'store']);
            Route::get('/configurations/{id}', [CustomSetupController::class, 'show']);
            Route::put('/configurations/{id}', [CustomSetupController::class, 'update']);
            Route::delete('/configurations/{id}', [CustomSetupController::class, 'destroy']);
            Route::post('/configurations/{id}/activate', [CustomSetupController::class, 'activate']);
            Route::post('/configurations/{id}/duplicate', [CustomSetupController::class, 'duplicate']);
            Route::post('/generate-payload', [CustomSetupController::class, 'generatePayload']);
            Route::post('/validate-payload', [CustomSetupController::class, 'validatePayload']);
            Route::post('/test-connection', [CustomSetupController::class, 'testConnection']);
            Route::post('/share', [CustomSetupController::class, 'share']);
            Route::post('/import', [CustomSetupController::class, 'import']);
            Route::post('/connect', [CustomSetupController::class, 'connect']);
            Route::post('/disconnect', [CustomSetupController::class, 'disconnect']);
        });
    });

    // Root-level aliases for custom-setup (matches both /api/custom-setup and /api/v1/custom-setup)
    Route::prefix('custom-setup')->group(function () {
        Route::get('/options', [CustomSetupController::class, 'getOptions']);
        Route::get('/configurations', [CustomSetupController::class, 'listConfigurations']);
        Route::post('/configurations', [CustomSetupController::class, 'store']);
        Route::get('/configurations/{id}', [CustomSetupController::class, 'show']);
        Route::put('/configurations/{id}', [CustomSetupController::class, 'update']);
        Route::delete('/configurations/{id}', [CustomSetupController::class, 'destroy']);
        Route::post('/configurations/{id}/activate', [CustomSetupController::class, 'activate']);
        Route::post('/configurations/{id}/duplicate', [CustomSetupController::class, 'duplicate']);
        Route::post('/generate-payload', [CustomSetupController::class, 'generatePayload']);
        Route::post('/validate-payload', [CustomSetupController::class, 'validatePayload']);
        Route::post('/test-connection', [CustomSetupController::class, 'testConnection']);
        Route::post('/share', [CustomSetupController::class, 'share']);
        Route::post('/import', [CustomSetupController::class, 'import']);
        Route::post('/connect', [CustomSetupController::class, 'connect']);
        Route::post('/disconnect', [CustomSetupController::class, 'disconnect']);
    });

    // Root-level aliases for backward compatibility
    Route::get('/mobile/config', [MobileApiController::class, 'config']);
    Route::get('/mobile/servers', [MobileApiController::class, 'servers']);
    Route::post('/init', [MkTunnelApiController::class, 'init']);
    Route::get('/config/sync', [MkTunnelApiController::class, 'syncConfig']);
    Route::post('/time/add-reward', [MkTunnelApiController::class, 'addReward']);
    Route::post('/voucher/redeem', [MkTunnelApiController::class, 'redeemVoucher']);
    Route::get('/ip-info', [MkTunnelApiController::class, 'ipInfo']);
});
