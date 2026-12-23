@extends('layouts.admin')

@section('title', 'Ad Network Control (AdMob & Start.io)')

@section('content')
@php
    $adsCfg = $config->ads_json ?? [];
    $startioStatus = $adsCfg['startio_status'] ?? 'disabled';
    $admobOn = ($settings->admob_status === 'enabled');
    $startioOn = ($startioStatus === 'enabled');
    $activeNetwork = ($admobOn && $startioOn) ? 'both' : ($startioOn ? 'startio' : ($admobOn ? 'admob' : 'none'));
    $startioAppId = $adsCfg['startio_app_id'] ?? '211827781';
    $startioAccountId = $adsCfg['startio_account_id'] ?? '192444746';
    $startioTestAds = !empty($adsCfg['startio_test_ads']);
    $startioBanner = array_key_exists('startio_banner_enabled', $adsCfg) ? (bool)$adsCfg['startio_banner_enabled'] : true;
    $startioInterstitial = array_key_exists('startio_interstitial_enabled', $adsCfg) ? (bool)$adsCfg['startio_interstitial_enabled'] : true;
    $startioRewarded = array_key_exists('startio_rewarded_enabled', $adsCfg) ? (bool)$adsCfg['startio_rewarded_enabled'] : true;
    $startioReturnAds = !empty($adsCfg['startio_return_ads_enabled']);
@endphp

<div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between mb-4 gap-3">
    <div>
        <h3 class="fw-bold mb-1">Ad Network Control (Google AdMob &amp; Start.io)</h3>
        <p class="text-secondary small mb-0">
            অ্যাডমিন প্যানেল থেকে ডাইনামিকলি Google AdMob এবং Start.io কন্ট্রোল করুন। যেটা ON করবেন শুধু সেটাই অ্যাপে শো করবে, যেটা OFF করবেন সেটা আর শো করবে না।
        </p>
    </div>
    <div class="d-flex flex-wrap align-items-center gap-2">
        <span class="badge bg-success py-2 px-3">Config v{{ $settings->config_version }}</span>
        <span class="badge {{ $activeNetwork === 'none' ? 'bg-danger' : 'bg-info text-dark' }} py-2 px-3" id="activeNetworkBadge">
            Active: {{ strtoupper($activeNetwork) }}
        </span>
    </div>
</div>

@if(session('success'))
<div class="alert alert-success alert-dismissible fade show" role="alert">
    <i class="fa-solid fa-circle-check me-2"></i> {{ session('success') }}
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
</div>
@endif

<form action="{{ route('admin.ads.update') }}" method="POST">
    @csrf

    <!-- Quick Active Ad Network Switcher -->
    <div class="card bg-body-tertiary border-secondary-subtle shadow-sm mb-4">
        <div class="card-body py-3 d-flex flex-column flex-lg-row align-items-lg-center justify-content-between gap-3">
            <div>
                <h6 class="mb-1 fw-bold text-white"><i class="fa-solid fa-sliders text-info me-2"></i>Quick Ad Network Mode</h6>
                <small class="text-secondary">১ ক্লিকে সিলেক্ট করুন অ্যাপে কোন নেটওয়ার্কের অ্যাড চলবে (Save বাটনে ক্লিক করতে ভুলবেন না)</small>
            </div>
            <div class="d-flex flex-wrap gap-2">
                <button type="button" class="btn btn-sm btn-outline-primary" id="btnModeAdmob">
                    <i class="fa-brands fa-google me-1"></i> Only AdMob
                </button>
                <button type="button" class="btn btn-sm btn-outline-info" id="btnModeStartio">
                    <i class="fa-solid fa-bolt me-1"></i> Only Start.io
                </button>
                <button type="button" class="btn btn-sm btn-outline-success" id="btnModeBoth">
                    <i class="fa-solid fa-layer-group me-1"></i> Both (AdMob + Start.io)
                </button>
                <button type="button" class="btn btn-sm btn-outline-danger" id="btnModeNone">
                    <i class="fa-solid fa-ban me-1"></i> All Ads OFF
                </button>
            </div>
        </div>
    </div>

    <!-- Card 1: Google AdMob Configuration -->
    <div class="card bg-body-tertiary border-secondary-subtle shadow-sm mb-4">
        <div class="card-header bg-dark border-secondary-subtle py-3 d-flex flex-wrap justify-content-between align-items-center gap-2">
            <h5 class="mb-0 fw-bold text-white d-flex align-items-center">
                <i class="fa-brands fa-google text-primary me-2 fs-4"></i> Google AdMob Configuration
            </h5>
            <div class="d-flex flex-wrap align-items-center gap-2">
                <button type="button" class="btn btn-sm btn-outline-info" id="btnFillSampleAds">
                    <i class="fa-brands fa-google me-1"></i> Test IDs
                </button>
                <button type="button" class="btn btn-sm btn-outline-success" id="btnEnableAll">
                    <i class="fa-solid fa-toggle-on me-1"></i> All ON
                </button>
                <button type="button" class="btn btn-sm btn-outline-danger" id="btnDisableAll">
                    <i class="fa-solid fa-toggle-off me-1"></i> All OFF
                </button>
                <select name="admob_status" id="admobStatusSelect" class="form-select form-select-sm bg-dark text-white border-secondary" style="width: 150px;">
                    <option value="enabled" {{ $settings->admob_status === 'enabled' ? 'selected' : '' }}>🟢 AdMob ON</option>
                    <option value="disabled" {{ $settings->admob_status === 'disabled' ? 'selected' : '' }}>🔴 AdMob OFF</option>
                </select>
            </div>
        </div>
        <div class="card-body p-4">
            <div class="row g-4">
                <!-- Row 1: App ID & Banner ID -->
                <div class="col-12 col-md-6">
                    <label class="form-label small fw-semibold text-secondary">AdMob App ID</label>
                    <input type="text" name="admob_app_id" id="admobAppId" class="form-control font-monospace" value="{{ $settings->admob_app_id }}" placeholder="ca-app-pub-XXXXXXXXXXXXXXXX~YYYYYYYYYY">
                    <small class="text-secondary" style="font-size: 0.75rem;">Primary application ID from your Google AdMob dashboard</small>
                </div>

                <div class="col-12 col-md-6">
                    <div class="d-flex justify-content-between align-items-center mb-1">
                        <label class="form-label small fw-semibold text-secondary mb-0">AdMob Banner ID</label>
                        <div class="form-check form-switch mb-0">
                            <input class="form-check-input" type="checkbox" name="banner_enabled" id="bannerSwitch" value="1" {{ $settings->admob_banner_enabled ? 'checked' : '' }}>
                            <label class="form-check-label small fw-semibold text-white" for="bannerSwitch">Active</label>
                        </div>
                    </div>
                    <input type="text" name="admob_banner_id" id="bannerId" class="form-control font-monospace" value="{{ $settings->admob_banner_id }}" placeholder="ca-app-pub-XXXXXXXXXXXXXXXX/YYYYYYYYYY">
                    <small class="text-secondary" style="font-size: 0.75rem;">Banner ad displayed at bottom/top of the screen</small>
                </div>

                <!-- Row 2: Interstitial ID & Rewarded ID -->
                <div class="col-12 col-md-6">
                    <div class="d-flex justify-content-between align-items-center mb-1">
                        <label class="form-label small fw-semibold text-secondary mb-0">AdMob Interstitial ID</label>
                        <div class="form-check form-switch mb-0">
                            <input class="form-check-input" type="checkbox" name="interstitial_enabled" id="interstitialSwitch" value="1" {{ $settings->admob_interstitial_enabled ? 'checked' : '' }}>
                            <label class="form-check-label small fw-semibold text-white" for="interstitialSwitch">Active</label>
                        </div>
                    </div>
                    <input type="text" name="admob_interstitial_id" id="interstitialId" class="form-control font-monospace" value="{{ $settings->admob_interstitial_id }}" placeholder="ca-app-pub-XXXXXXXXXXXXXXXX/YYYYYYYYYY">
                    <small class="text-secondary" style="font-size: 0.75rem;">Full-screen interstitial ad shown after clicking START button</small>
                </div>

                <div class="col-12 col-md-6">
                    <div class="d-flex justify-content-between align-items-center mb-1">
                        <label class="form-label small fw-semibold text-secondary mb-0">AdMob Rewarded Video ID</label>
                        <div class="form-check form-switch mb-0">
                            <input class="form-check-input" type="checkbox" name="rewarded_enabled" id="rewardedSwitch" value="1" {{ $settings->admob_rewarded_enabled ? 'checked' : '' }}>
                            <label class="form-check-label small fw-semibold text-white" for="rewardedSwitch">Active</label>
                        </div>
                    </div>
                    <input type="text" name="admob_rewarded_id" id="rewardedId" class="form-control font-monospace" value="{{ $settings->admob_rewarded_id }}" placeholder="ca-app-pub-XXXXXXXXXXXXXXXX/YYYYYYYYYY">
                    <small class="text-secondary" style="font-size: 0.75rem;">Video rewarded ad shown when user clicks "Add 5hrs"</small>
                </div>

                <!-- Row 3: Native ID & App Open ID -->
                <div class="col-12 col-md-6">
                    <div class="d-flex justify-content-between align-items-center mb-1">
                        <label class="form-label small fw-semibold text-secondary mb-0">AdMob Native Ad ID</label>
                        <div class="form-check form-switch mb-0">
                            <input class="form-check-input" type="checkbox" name="native_enabled" id="nativeSwitch" value="1" {{ $settings->admob_native_enabled ? 'checked' : '' }}>
                            <label class="form-check-label small fw-semibold text-white" for="nativeSwitch">Active</label>
                        </div>
                    </div>
                    <input type="text" name="admob_native_id" id="nativeId" class="form-control font-monospace" value="{{ $settings->admob_native_id }}" placeholder="ca-app-pub-XXXXXXXXXXXXXXXX/YYYYYYYYYY">
                    <small class="text-secondary" style="font-size: 0.75rem;">In-feed native custom card ad</small>
                </div>

                <div class="col-12 col-md-6">
                    <div class="d-flex justify-content-between align-items-center mb-1">
                        <label class="form-label small fw-semibold text-secondary mb-0">AdMob App Open Ad ID</label>
                        <div class="form-check form-switch mb-0">
                            <input class="form-check-input" type="checkbox" name="app_open_enabled" id="appOpenSwitch" value="1" {{ $settings->admob_app_open_enabled ? 'checked' : '' }}>
                            <label class="form-check-label small fw-semibold text-white" for="appOpenSwitch">Active</label>
                        </div>
                    </div>
                    <input type="text" name="admob_app_open_id" id="appOpenId" class="form-control font-monospace" value="{{ $settings->admob_app_open_id }}" placeholder="ca-app-pub-XXXXXXXXXXXXXXXX/YYYYYYYYYY">
                    <small class="text-secondary" style="font-size: 0.75rem;">Splash / App launch open ad</small>
                </div>

                <div class="col-12 col-md-6">
                    <div class="d-flex justify-content-between align-items-center mb-1">
                        <label class="form-label small fw-semibold text-secondary mb-0">AdMob Rewarded Interstitial ID</label>
                        <div class="form-check form-switch mb-0">
                            <input class="form-check-input" type="checkbox" name="rewarded_interstitial_enabled" id="rewardedInterstitialSwitch" value="1" {{ !empty($adsCfg['rewarded_interstitial_enabled']) ? 'checked' : '' }}>
                            <label class="form-check-label small fw-semibold text-white" for="rewardedInterstitialSwitch">Active</label>
                        </div>
                    </div>
                    <input type="text" name="admob_rewarded_interstitial_id" id="rewardedInterstitialId" class="form-control font-monospace" value="{{ $adsCfg['admob_rewarded_interstitial_id'] ?? 'ca-app-pub-7123383137224753/6065920595' }}" placeholder="ca-app-pub-XXXXXXXXXXXXXXXX/YYYYYYYYYY">
                    <small class="text-secondary" style="font-size: 0.75rem;">Rewarded interstitial ad shown after connect when enabled</small>
                </div>
            </div>
        </div>
    </div>

    <!-- Card 2: Start.io Configuration -->
    <div class="card bg-body-tertiary border-secondary-subtle shadow-sm mb-4">
        <div class="card-header bg-dark border-secondary-subtle py-3 d-flex flex-wrap justify-content-between align-items-center gap-2">
            <h5 class="mb-0 fw-bold text-white d-flex align-items-center">
                <i class="fa-solid fa-bolt text-info me-2 fs-4"></i> Start.io (StartApp) Configuration
            </h5>
            <div class="d-flex flex-wrap align-items-center gap-2">
                <button type="button" class="btn btn-sm btn-outline-success" id="btnStartioEnableAll">
                    <i class="fa-solid fa-toggle-on me-1"></i> All ON
                </button>
                <button type="button" class="btn btn-sm btn-outline-danger" id="btnStartioDisableAll">
                    <i class="fa-solid fa-toggle-off me-1"></i> All OFF
                </button>
                <select name="startio_status" id="startioStatusSelect" class="form-select form-select-sm bg-dark text-white border-secondary" style="width: 155px;">
                    <option value="enabled" {{ $startioStatus === 'enabled' ? 'selected' : '' }}>🟢 Start.io ON</option>
                    <option value="disabled" {{ $startioStatus === 'disabled' ? 'selected' : '' }}>🔴 Start.io OFF</option>
                </select>
            </div>
        </div>
        <div class="card-body p-4">
            <div class="row g-4">
                <div class="col-12 col-md-5">
                    <label class="form-label small fw-semibold text-secondary">Start.io App ID</label>
                    <input type="text" name="startio_app_id" id="startioAppId" class="form-control font-monospace" value="{{ $startioAppId }}" placeholder="e.g. 211827781">
                    <small class="text-secondary" style="font-size: 0.75rem;">Start.io Portal → My Apps → App ID (একটি App ID দিয়েই সব Start.io অ্যাড চলে)</small>
                </div>

                <div class="col-12 col-md-4">
                    <label class="form-label small fw-semibold text-secondary">Start.io Account ID (Publisher ID)</label>
                    <input type="text" name="startio_account_id" id="startioAccountId" class="form-control font-monospace" value="{{ $startioAccountId }}" placeholder="e.g. 192444746">
                    <small class="text-secondary" style="font-size: 0.75rem;">app-ads.txt ভেরিফিকেশনের জন্য Publisher Account ID</small>
                </div>

                <div class="col-12 col-md-3 d-flex align-items-center">
                    <div class="form-check form-switch mt-md-3">
                        <input class="form-check-input" type="checkbox" name="startio_test_ads" id="startioTestAdsSwitch" value="1" {{ $startioTestAds ? 'checked' : '' }}>
                        <label class="form-check-label small fw-semibold text-warning" for="startioTestAdsSwitch">Start.io Test Ads Mode</label>
                        <div class="text-secondary" style="font-size: 0.72rem;">শুধু টেস্টিং এর সময় ON রাখুন</div>
                    </div>
                </div>

                <!-- Start.io Format Switches -->
                <div class="col-12">
                    <div class="row g-3 pt-2">
                        <div class="col-12 col-sm-6 col-lg-3">
                            <div class="p-3 rounded border border-secondary-subtle bg-dark d-flex justify-content-between align-items-center">
                                <div>
                                    <div class="small fw-bold text-white">Banner Ad</div>
                                    <div class="text-secondary" style="font-size: 0.72rem;">Bottom banner</div>
                                </div>
                                <div class="form-check form-switch mb-0">
                                    <input class="form-check-input" type="checkbox" name="startio_banner_enabled" id="startioBannerSwitch" value="1" {{ $startioBanner ? 'checked' : '' }}>
                                </div>
                            </div>
                        </div>

                        <div class="col-12 col-sm-6 col-lg-3">
                            <div class="p-3 rounded border border-secondary-subtle bg-dark d-flex justify-content-between align-items-center">
                                <div>
                                    <div class="small fw-bold text-white">Interstitial Ad</div>
                                    <div class="text-secondary" style="font-size: 0.72rem;">On START connect</div>
                                </div>
                                <div class="form-check form-switch mb-0">
                                    <input class="form-check-input" type="checkbox" name="startio_interstitial_enabled" id="startioInterstitialSwitch" value="1" {{ $startioInterstitial ? 'checked' : '' }}>
                                </div>
                            </div>
                        </div>

                        <div class="col-12 col-sm-6 col-lg-3">
                            <div class="p-3 rounded border border-secondary-subtle bg-dark d-flex justify-content-between align-items-center">
                                <div>
                                    <div class="small fw-bold text-white">Rewarded Video</div>
                                    <div class="text-secondary" style="font-size: 0.72rem;">Add 5hrs / Connect</div>
                                </div>
                                <div class="form-check form-switch mb-0">
                                    <input class="form-check-input" type="checkbox" name="startio_rewarded_enabled" id="startioRewardedSwitch" value="1" {{ $startioRewarded ? 'checked' : '' }}>
                                </div>
                            </div>
                        </div>

                        <div class="col-12 col-sm-6 col-lg-3">
                            <div class="p-3 rounded border border-secondary-subtle bg-dark d-flex justify-content-between align-items-center">
                                <div>
                                    <div class="small fw-bold text-white">Return / Splash Ad</div>
                                    <div class="text-secondary" style="font-size: 0.72rem;">On app resume</div>
                                </div>
                                <div class="form-check form-switch mb-0">
                                    <input class="form-check-input" type="checkbox" name="startio_return_ads_enabled" id="startioReturnSwitch" value="1" {{ $startioReturnAds ? 'checked' : '' }}>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Card 3: Timing & Save -->
    <div class="card bg-body-tertiary border-secondary-subtle shadow-sm mb-4">
        <div class="card-body p-4">
            <h6 class="fw-bold text-white mb-3"><i class="fa-solid fa-stopwatch text-warning me-2"></i> Ad Timing &amp; Reward Settings (Shared)</h6>
            <div class="row g-3">
                <div class="col-12 col-md-6">
                    <label class="form-label small fw-semibold text-secondary mb-1">START Button Click Ad Delay (Seconds)</label>
                    <div class="input-group">
                        <span class="input-group-text bg-dark text-white border-secondary"><i class="fa-regular fa-clock"></i></span>
                        <input type="number" name="ad_delay_seconds" id="adDelaySeconds" class="form-control font-monospace fw-bold" value="{{ $settings->ad_delay_seconds ?? 3 }}" min="1" max="15">
                        <span class="input-group-text bg-dark text-secondary border-secondary">Seconds</span>
                    </div>
                    <small class="text-info" style="font-size: 0.75rem;">
                        <i class="fa-solid fa-circle-info me-1"></i> স্টার্ট বাটনে ক্লিক করার কত সেকেন্ড পরে বিজ্ঞাপন আসবে (ডিফল্ট: ২ বা ৩ সেকেন্ড)।
                    </small>
                </div>

                <div class="col-12 col-md-6">
                    <label class="form-label small fw-semibold text-secondary mb-1">Rewarded Ad Bonus Time (Minutes)</label>
                    <div class="input-group">
                        <span class="input-group-text bg-dark text-white border-secondary"><i class="fa-solid fa-gift"></i></span>
                        <input type="number" name="reward_minutes" id="rewardMinutes" class="form-control font-monospace fw-bold" value="{{ $settings->reward_ad_add_minutes ?? 300 }}" min="10" max="1440">
                        <span class="input-group-text bg-dark text-secondary border-secondary">Minutes (300 min = 5 hours)</span>
                    </div>
                    <small class="text-secondary" style="font-size: 0.75rem;">User earns this amount of time credit for each completed rewarded ad</small>
                </div>
            </div>

            <div class="mt-4">
                <button type="submit" class="btn btn-success w-100 py-3 fw-bold fs-6 shadow-sm" style="background-color: #2e7d32; border-color: #2e7d32;">
                    <i class="fa-regular fa-circle-check me-2"></i> Save AdMob &amp; Start.io Settings
                </button>
            </div>
        </div>
    </div>
</form>

<!-- Live API Output Status -->
<div class="card bg-body-tertiary border-secondary-subtle shadow-sm">
    <div class="card-header bg-transparent border-secondary-subtle py-3 d-flex justify-content-between align-items-center">
        <h6 class="mb-0 fw-bold"><i class="fa-solid fa-code text-info me-2"></i>Live Dynamic Output for Flutter App (<code>GET /api/v1/config/sync</code> &amp; <code>POST /api/v1/init</code>)</h6>
        <a href="{{ url('/app-ads.txt') }}" target="_blank" class="btn btn-sm btn-outline-secondary">
            <i class="fa-solid fa-file-lines me-1"></i> View app-ads.txt
        </a>
    </div>
    <div class="card-body p-0">
        <pre class="m-0 p-3 bg-dark text-success font-monospace small" style="max-height: 300px; overflow-y: auto;">{
  "admob": {
    "active_ad_network": "{{ $activeNetwork }}",
    "admob_status": "{{ $settings->admob_status }}",
    "app_id": "{{ $settings->admob_app_id }}",
    "banner_enabled": {{ $settings->admob_banner_enabled ? 'true' : 'false' }},
    "interstitial_enabled": {{ $settings->admob_interstitial_enabled ? 'true' : 'false' }},
    "rewarded_enabled": {{ $settings->admob_rewarded_enabled ? 'true' : 'false' }},
    "native_enabled": {{ $settings->admob_native_enabled ? 'true' : 'false' }},
    "app_open_enabled": {{ $settings->admob_app_open_enabled ? 'true' : 'false' }},
    "startio_status": "{{ $startioStatus }}",
    "startio_app_id": "{{ $startioAppId }}",
    "startio_test_ads": {{ $startioTestAds ? 'true' : 'false' }},
    "startio_banner_enabled": {{ $startioBanner ? 'true' : 'false' }},
    "startio_interstitial_enabled": {{ $startioInterstitial ? 'true' : 'false' }},
    "startio_rewarded_enabled": {{ $startioRewarded ? 'true' : 'false' }},
    "startio_return_ads_enabled": {{ $startioReturnAds ? 'true' : 'false' }},
    "ad_delay_seconds": {{ $settings->ad_delay_seconds ?? 3 }}
  },
  "startio": {
    "status": "{{ $startioStatus }}",
    "app_id": "{{ $startioAppId }}",
    "account_id": "{{ $startioAccountId }}",
    "test_ads": {{ $startioTestAds ? 'true' : 'false' }},
    "banner_enabled": {{ $startioBanner ? 'true' : 'false' }},
    "interstitial_enabled": {{ $startioInterstitial ? 'true' : 'false' }},
    "rewarded_enabled": {{ $startioRewarded ? 'true' : 'false' }},
    "return_ads_enabled": {{ $startioReturnAds ? 'true' : 'false' }}
  }
}</pre>
    </div>
</div>
@endsection

@section('scripts')
<script>
    function refreshActiveBadge() {
        const admobOn = document.getElementById('admobStatusSelect').value === 'enabled';
        const startioOn = document.getElementById('startioStatusSelect').value === 'enabled';
        const badge = document.getElementById('activeNetworkBadge');
        let mode = 'NONE';
        if (admobOn && startioOn) mode = 'BOTH';
        else if (admobOn) mode = 'ADMOB';
        else if (startioOn) mode = 'STARTIO';
        badge.textContent = 'Active: ' + mode;
        badge.className = 'badge py-2 px-3 ' + (mode === 'NONE' ? 'bg-danger' : 'bg-info text-dark');
    }

    document.getElementById('admobStatusSelect').addEventListener('change', refreshActiveBadge);
    document.getElementById('startioStatusSelect').addEventListener('change', refreshActiveBadge);

    // Quick Mode Buttons
    document.getElementById('btnModeAdmob').addEventListener('click', function() {
        document.getElementById('admobStatusSelect').value = 'enabled';
        document.getElementById('startioStatusSelect').value = 'disabled';
        refreshActiveBadge();
    });

    document.getElementById('btnModeStartio').addEventListener('click', function() {
        document.getElementById('admobStatusSelect').value = 'disabled';
        document.getElementById('startioStatusSelect').value = 'enabled';
        refreshActiveBadge();
    });

    document.getElementById('btnModeBoth').addEventListener('click', function() {
        document.getElementById('admobStatusSelect').value = 'enabled';
        document.getElementById('startioStatusSelect').value = 'enabled';
        refreshActiveBadge();
    });

    document.getElementById('btnModeNone').addEventListener('click', function() {
        document.getElementById('admobStatusSelect').value = 'disabled';
        document.getElementById('startioStatusSelect').value = 'disabled';
        refreshActiveBadge();
    });

    // Fill Google Official Test Ad IDs
    document.getElementById('btnFillSampleAds').addEventListener('click', function() {
        document.getElementById('admobAppId').value = 'ca-app-pub-3940256099942544~3347511713';
        document.getElementById('bannerId').value = 'ca-app-pub-3940256099942544/6300978111';
        document.getElementById('interstitialId').value = 'ca-app-pub-3940256099942544/1033173712';
        document.getElementById('rewardedId').value = 'ca-app-pub-3940256099942544/5224354917';
        document.getElementById('nativeId').value = 'ca-app-pub-3940256099942544/2247696110';
        document.getElementById('appOpenId').value = 'ca-app-pub-3940256099942544/9257390301';
        document.getElementById('admobStatusSelect').value = 'enabled';
        refreshActiveBadge();
    });

    // AdMob All ON / OFF
    document.getElementById('btnEnableAll').addEventListener('click', function() {
        document.getElementById('bannerSwitch').checked = true;
        document.getElementById('interstitialSwitch').checked = true;
        document.getElementById('rewardedSwitch').checked = true;
        document.getElementById('nativeSwitch').checked = true;
        document.getElementById('appOpenSwitch').checked = true;
        document.getElementById('rewardedInterstitialSwitch').checked = true;
        document.getElementById('admobStatusSelect').value = 'enabled';
        refreshActiveBadge();
    });

    document.getElementById('btnDisableAll').addEventListener('click', function() {
        document.getElementById('bannerSwitch').checked = false;
        document.getElementById('interstitialSwitch').checked = false;
        document.getElementById('rewardedSwitch').checked = false;
        document.getElementById('nativeSwitch').checked = false;
        document.getElementById('appOpenSwitch').checked = false;
        document.getElementById('rewardedInterstitialSwitch').checked = false;
        document.getElementById('admobStatusSelect').value = 'disabled';
        refreshActiveBadge();
    });

    // Start.io All ON / OFF
    document.getElementById('btnStartioEnableAll').addEventListener('click', function() {
        document.getElementById('startioBannerSwitch').checked = true;
        document.getElementById('startioInterstitialSwitch').checked = true;
        document.getElementById('startioRewardedSwitch').checked = true;
        document.getElementById('startioReturnSwitch').checked = true;
        document.getElementById('startioStatusSelect').value = 'enabled';
        refreshActiveBadge();
    });

    document.getElementById('btnStartioDisableAll').addEventListener('click', function() {
        document.getElementById('startioBannerSwitch').checked = false;
        document.getElementById('startioInterstitialSwitch').checked = false;
        document.getElementById('startioRewardedSwitch').checked = false;
        document.getElementById('startioReturnSwitch').checked = false;
        document.getElementById('startioStatusSelect').value = 'disabled';
        refreshActiveBadge();
    });
</script>
@endsection
