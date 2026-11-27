<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\MobileApiController;
use App\Http\Controllers\Api\DrawerApiController;
use App\Http\Middleware\LogApiRequests;

Route::middleware([LogApiRequests::class])->group(function () {
    // Standard /api/v1 prefix
    Route::prefix('v1')->group(function () {
        // Core mobile config & servers
        Route::get('/mobile/config', [MobileApiController::class, 'config']);
        Route::get('/mobile/servers', [MobileApiController::class, 'servers']);
        Route::get('/mobile/app-version', [MobileApiController::class, 'appVersion']);
        Route::get('/mobile/announcement', [MobileApiController::class, 'announcement']);
        Route::get('/mobile/status', [MobileApiController::class, 'status']);
        Route::post('/mobile/feedback', [MobileApiController::class, 'feedback']);

        // 1. Custom Server & Test
        Route::post('/tools/test-server', [DrawerApiController::class, 'testServer'])->middleware('throttle:20,1');
        Route::post('/user/custom-servers', [DrawerApiController::class, 'saveCustomServer']);
        Route::get('/user/custom-servers', [DrawerApiController::class, 'listCustomServers']);

        // 2. Export / Import Config (Encrypt / Decrypt)
        Route::post('/config/encrypt', [DrawerApiController::class, 'encryptConfig']);
        Route::post('/config/decrypt', [DrawerApiController::class, 'decryptConfig']);

        // 3. Redeem Voucher & Rewarded Ad Time
        Route::post('/voucher/redeem', [DrawerApiController::class, 'redeemVoucher'])->middleware('throttle:20,1');
        Route::post('/voucher/add-ad-time', [DrawerApiController::class, 'addAdTime']);

        // 4. HWID & Device Registration
        Route::post('/device/register', [DrawerApiController::class, 'registerDevice']);

        // 5. Beginner Tutorials
        Route::get('/tutorials', [DrawerApiController::class, 'getTutorials']);

        // 6. IP Address Checker
        Route::get('/tools/ip-info', [DrawerApiController::class, 'getIpInfo']);

        // 7. HostName Finder (DNS & Reverse IP Lookup)
        Route::post('/tools/hostname-lookup', [DrawerApiController::class, 'hostnameLookup'])->middleware('throttle:20,1');

        // 8. SlowDNS Resolvers
        Route::get('/tools/slowdns-list', [DrawerApiController::class, 'getSlowDnsList']);

        // 9. Mobile IP Hunter Presets
        Route::get('/tools/ip-hunter-presets', [DrawerApiController::class, 'getIpHunterPresets']);

        // 10. Protocols & V2Ray/OpenVPN Settings
        Route::get('/settings/protocols', [DrawerApiController::class, 'getProtocolSettings']);

        // 13. Theme Settings
        Route::get('/settings/theme', [DrawerApiController::class, 'getThemeSettings']);

        // 14. Custom Setup & Dynamic Payload Generator Module
        Route::prefix('custom-setup')->group(function () {
            Route::get('/options', [\App\Http\Controllers\Api\CustomSetupController::class, 'getOptions']);
            Route::get('/configurations', [\App\Http\Controllers\Api\CustomSetupController::class, 'listConfigurations']);
            Route::post('/configurations', [\App\Http\Controllers\Api\CustomSetupController::class, 'store']);
            Route::get('/configurations/{id}', [\App\Http\Controllers\Api\CustomSetupController::class, 'show']);
            Route::put('/configurations/{id}', [\App\Http\Controllers\Api\CustomSetupController::class, 'update']);
            Route::delete('/configurations/{id}', [\App\Http\Controllers\Api\CustomSetupController::class, 'destroy']);
            Route::post('/configurations/{id}/activate', [\App\Http\Controllers\Api\CustomSetupController::class, 'activate']);
            Route::post('/configurations/{id}/duplicate', [\App\Http\Controllers\Api\CustomSetupController::class, 'duplicate']);
            Route::post('/generate-payload', [\App\Http\Controllers\Api\CustomSetupController::class, 'generatePayload']);
            Route::post('/validate-payload', [\App\Http\Controllers\Api\CustomSetupController::class, 'validatePayload']);
            Route::post('/test-connection', [\App\Http\Controllers\Api\CustomSetupController::class, 'testConnection']);
            Route::post('/share', [\App\Http\Controllers\Api\CustomSetupController::class, 'share']);
            Route::post('/import', [\App\Http\Controllers\Api\CustomSetupController::class, 'import']);
            Route::post('/connect', [\App\Http\Controllers\Api\CustomSetupController::class, 'connect']);
            Route::post('/disconnect', [\App\Http\Controllers\Api\CustomSetupController::class, 'disconnect']);
        });
    });

    // Root-level aliases for custom-setup (matches both /api/custom-setup and /api/v1/custom-setup)
    Route::prefix('custom-setup')->group(function () {
        Route::get('/options', [\App\Http\Controllers\Api\CustomSetupController::class, 'getOptions']);
        Route::get('/configurations', [\App\Http\Controllers\Api\CustomSetupController::class, 'listConfigurations']);
        Route::post('/configurations', [\App\Http\Controllers\Api\CustomSetupController::class, 'store']);
        Route::get('/configurations/{id}', [\App\Http\Controllers\Api\CustomSetupController::class, 'show']);
        Route::put('/configurations/{id}', [\App\Http\Controllers\Api\CustomSetupController::class, 'update']);
        Route::delete('/configurations/{id}', [\App\Http\Controllers\Api\CustomSetupController::class, 'destroy']);
        Route::post('/configurations/{id}/activate', [\App\Http\Controllers\Api\CustomSetupController::class, 'activate']);
        Route::post('/configurations/{id}/duplicate', [\App\Http\Controllers\Api\CustomSetupController::class, 'duplicate']);
        Route::post('/generate-payload', [\App\Http\Controllers\Api\CustomSetupController::class, 'generatePayload']);
        Route::post('/validate-payload', [\App\Http\Controllers\Api\CustomSetupController::class, 'validatePayload']);
        Route::post('/test-connection', [\App\Http\Controllers\Api\CustomSetupController::class, 'testConnection']);
        Route::post('/share', [\App\Http\Controllers\Api\CustomSetupController::class, 'share']);
        Route::post('/import', [\App\Http\Controllers\Api\CustomSetupController::class, 'import']);
        Route::post('/connect', [\App\Http\Controllers\Api\CustomSetupController::class, 'connect']);
        Route::post('/disconnect', [\App\Http\Controllers\Api\CustomSetupController::class, 'disconnect']);
    });

    // Root-level aliases for backward compatibility
    Route::get('/mobile/config', [MobileApiController::class, 'config']);
    Route::get('/mobile/servers', [MobileApiController::class, 'servers']);
});
