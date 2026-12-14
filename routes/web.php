<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ServerController;
use App\Http\Controllers\Admin\DnsController;
use App\Http\Controllers\Admin\CredentialController;
use App\Http\Controllers\Admin\JsonConfigController;
use App\Http\Controllers\Admin\AnalyticsController;
use App\Http\Controllers\Admin\LogController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\Admin\AdController;
use App\Http\Controllers\Admin\VoucherController;
use App\Http\Controllers\Admin\DeviceController;
use App\Http\Controllers\Admin\TutorialController;
use App\Http\Controllers\Admin\DnsResolverController;

// Root: Directly redirects to Login panel if guest, or Dashboard if authenticated
Route::get('/', function () {
    if (Auth::guard('admin')->check()) {
        return redirect()->route('admin.dashboard');
    }
    return redirect()->route('login');
});

// Public Legal Pages & AdMob app-ads.txt
Route::get('/privacy-policy', [App\Http\Controllers\LegalController::class, 'privacy'])->name('legal.privacy');
Route::get('/terms-and-conditions', [App\Http\Controllers\LegalController::class, 'terms'])->name('legal.terms');
Route::get('/app-ads.txt', function () {
    return response("google.com, pub-7123383137224753, DIRECT, f08c47fec0942fa0\n", 200)
        ->header('Content-Type', 'text/plain; charset=UTF-8');
});

// Authentication
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Protected Admin Panel Routes
Route::middleware(['auth:admin'])->group(function () {
    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('admin.dashboard');
    Route::get('/admin/dashboard/stats', [DashboardController::class, 'stats'])->name('admin.dashboard.stats');

    // Server Management (Section 5: /panel-serve)
    Route::get('/panel-serve', [ServerController::class, 'index'])->name('admin.servers.index');
    Route::get('/panel-serve/create', [ServerController::class, 'create'])->name('admin.servers.create');
    Route::post('/panel-serve', [ServerController::class, 'store'])->name('admin.servers.store');
    Route::match(['get', 'post', 'delete'], '/panel-serve/bulk-delete', [ServerController::class, 'bulkDestroy'])->name('admin.servers.bulkDestroy');
    Route::match(['get', 'post', 'delete'], '/panel serve/bulk delete', [ServerController::class, 'bulkDestroy']);
    Route::match(['get', 'post', 'delete'], '/panel%20serve/bulk%20delete', [ServerController::class, 'bulkDestroy']);
    Route::get('/panel-serve/{server}', [ServerController::class, 'show'])->name('admin.servers.show')->whereNumber('server');
    Route::get('/panel-serve/{server}/edit', [ServerController::class, 'edit'])->name('admin.servers.edit')->whereNumber('server');
    Route::put('/panel-serve/{server}', [ServerController::class, 'update'])->name('admin.servers.update')->whereNumber('server');
    Route::delete('/panel-serve/{server}', [ServerController::class, 'destroy'])->name('admin.servers.destroy')->whereNumber('server');
    Route::post('/panel-serve/{server}/install', [ServerController::class, 'install'])->name('admin.servers.install')->whereNumber('server');
    Route::post('/panel-serve/{server}/restart', [ServerController::class, 'restart'])->name('admin.servers.restart')->whereNumber('server');
    Route::post('/panel-serve/{server}/stop', [ServerController::class, 'stop'])->name('admin.servers.stop')->whereNumber('server');
    Route::get('/panel-serve/{server}/test-connection', [ServerController::class, 'testConnection'])->name('admin.servers.test')->whereNumber('server');
    Route::get('/panel-serve/{server}/health-check', [ServerController::class, 'checkHealth'])->name('admin.servers.health')->whereNumber('server');
    Route::get('/panel-serve/jobs/{jobUuid}/status', [ServerController::class, 'jobStatus'])->name('admin.servers.jobStatus');
    Route::get('/panel-serve-logs', [ServerController::class, 'logs'])->name('admin.servers.logs');
    Route::post('/panel-serve/sync-free-servers', [ServerController::class, 'syncFreeServers'])->name('admin.servers.syncFree');

    // DNS Management (Section 6: /panel-dns)
    Route::get('/panel-dns', [DnsController::class, 'index'])->name('admin.dns.index');
    Route::post('/panel-dns', [DnsController::class, 'store'])->name('admin.dns.store');
    Route::match(['get', 'post', 'delete'], '/panel-dns/bulk-delete', [DnsController::class, 'bulkDestroy'])->name('admin.dns.bulkDestroy');
    Route::match(['get', 'post', 'delete'], '/panel dns/bulk delete', [DnsController::class, 'bulkDestroy']);
    Route::match(['get', 'post', 'delete'], '/panel%20dns/bulk%20delete', [DnsController::class, 'bulkDestroy']);
    Route::put('/panel-dns/{dnsRecord}', [DnsController::class, 'update'])->name('admin.dns.update')->whereNumber('dnsRecord');
    Route::delete('/panel-dns/{dnsRecord}', [DnsController::class, 'destroy'])->name('admin.dns.destroy')->whereNumber('dnsRecord');
    Route::get('/panel-dns/check-propagation', [DnsController::class, 'checkPropagation'])->name('admin.dns.propagation');
    Route::get('/panel-dns/check-port', [DnsController::class, 'checkPort'])->name('admin.dns.port');
    Route::post('/panel-dns/settings', [DnsController::class, 'updateSettings'])->name('admin.dns.settings');

    // Free Access Accounts (Section 4.4: /free-access-accounts)
    Route::get('/free-access-accounts', [CredentialController::class, 'index'])->name('admin.credentials.index');
    Route::post('/free-access-accounts/{credential}/rotate', [CredentialController::class, 'rotate'])->name('admin.credentials.rotate');
    Route::post('/free-access-accounts/{credential}/toggle', [CredentialController::class, 'toggle'])->name('admin.credentials.toggle');

    // Ads & Monetization Management
    Route::get('/ads-management', [AdController::class, 'index'])->name('admin.ads.index');
    Route::post('/ads-management', [AdController::class, 'update'])->name('admin.ads.update');

    // Vouchers & Time Settings
    Route::get('/vouchers', [VoucherController::class, 'index'])->name('admin.vouchers.index');
    Route::post('/vouchers/generate', [VoucherController::class, 'generate'])->name('admin.vouchers.generate');
    Route::post('/vouchers/{voucher}/revoke', [VoucherController::class, 'revoke'])->name('admin.vouchers.revoke');
    Route::delete('/vouchers/{voucher}', [VoucherController::class, 'destroy'])->name('admin.vouchers.destroy');

    // Devices & HWID Management
    Route::get('/devices', [DeviceController::class, 'index'])->name('admin.devices.index');
    Route::post('/devices/{device}/toggle-block', [DeviceController::class, 'toggleBlock'])->name('admin.devices.toggle-block');
    Route::post('/devices/{device}/toggle-vip', [DeviceController::class, 'toggleVip'])->name('admin.devices.toggle-vip');
    Route::post('/devices/{device}/add-time', [DeviceController::class, 'addTime'])->name('admin.devices.add-time');

    // Tutorials Management
    Route::get('/tutorials', [TutorialController::class, 'index'])->name('admin.tutorials.index');
    Route::post('/tutorials', [TutorialController::class, 'store'])->name('admin.tutorials.store');
    Route::put('/tutorials/{tutorial}', [TutorialController::class, 'update'])->name('admin.tutorials.update');
    Route::delete('/tutorials/{tutorial}', [TutorialController::class, 'destroy'])->name('admin.tutorials.destroy');

    // SlowDNS Resolvers
    Route::get('/dns-resolvers', [DnsResolverController::class, 'index'])->name('admin.dns-resolvers.index');
    Route::post('/dns-resolvers', [DnsResolverController::class, 'store'])->name('admin.dns-resolvers.store');
    Route::post('/dns-resolvers/{resolver}/toggle', [DnsResolverController::class, 'toggle'])->name('admin.dns-resolvers.toggle');
    Route::delete('/dns-resolvers/{resolver}', [DnsResolverController::class, 'destroy'])->name('admin.dns-resolvers.destroy');

    // Developer Profile & Support Contacts
    Route::get('/developer-support', [App\Http\Controllers\Admin\SupportContactController::class, 'index'])->name('admin.support.index');
    Route::post('/developer-support', [App\Http\Controllers\Admin\SupportContactController::class, 'update'])->name('admin.support.update');

    // Legal, Privacy Policy & App Theme
    Route::get('/legal-management', [App\Http\Controllers\LegalController::class, 'adminIndex'])->name('admin.legal.index');
    Route::post('/legal-management', [App\Http\Controllers\LegalController::class, 'adminUpdate'])->name('admin.legal.update');

    // JSON Configuration Management (Section 7: /panel-json)
    Route::get('/panel-json', [JsonConfigController::class, 'index'])->name('admin.config.index');
    Route::post('/panel-json', [JsonConfigController::class, 'update'])->name('admin.config.update');
    Route::post('/panel-json/rollback/{versionId}', [JsonConfigController::class, 'rollback'])->name('admin.config.rollback');
    Route::get('/panel-json/download', [JsonConfigController::class, 'download'])->name('admin.config.download');

    // Analytics (Section 4.5 & 21: /analytics)
    Route::get('/analytics', [AnalyticsController::class, 'index'])->name('admin.analytics.index');

    // Logs and Monitoring (Section 9 & 21: /logs)
    Route::get('/logs', [LogController::class, 'index'])->name('admin.logs.index');
    Route::post('/logs/clear', [LogController::class, 'clear'])->name('admin.logs.clear');

    // Settings (Section 8 & 21: /settings)
    Route::get('/settings', [SettingController::class, 'index'])->name('admin.settings.index');
    Route::post('/settings', [SettingController::class, 'update'])->name('admin.settings.update');
    Route::post('/settings/change-password', [SettingController::class, 'changePassword'])->name('admin.settings.password');
});
