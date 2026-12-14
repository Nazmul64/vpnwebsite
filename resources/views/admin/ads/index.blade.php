@extends('layouts.admin')

@section('title', 'Google AdMob Configuration')

@section('content')
<div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between mb-4 gap-3">
    <div>
        <h3 class="fw-bold mb-1">Google AdMob Configuration</h3>
        <p class="text-secondary small mb-0">Control AdMob ad units individually. Turn on or off each ad unit. When disabled, the ad will not show in the app. Configure START button delay (2-3 seconds).</p>
    </div>
    <div class="d-flex align-items-center gap-2">
        <button type="button" class="btn btn-sm btn-outline-info" id="btnFillSampleAds">
            <i class="fa-brands fa-google me-1"></i> Fill Google Test IDs
        </button>
        <button type="button" class="btn btn-sm btn-outline-success" id="btnEnableAll">
            <i class="fa-solid fa-toggle-on me-1"></i> Enable All
        </button>
        <button type="button" class="btn btn-sm btn-outline-danger" id="btnDisableAll">
            <i class="fa-solid fa-toggle-off me-1"></i> Disable All
        </button>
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

    <div class="card bg-body-tertiary border-secondary-subtle shadow-sm mb-4">
        <div class="card-header bg-dark border-secondary-subtle py-3 d-flex justify-content-between align-items-center">
            <h5 class="mb-0 fw-bold text-white d-flex align-items-center">
                <i class="fa-brands fa-google text-primary me-2 fs-4"></i> Google AdMob Configuration
            </h5>
            <div class="d-flex align-items-center gap-2">
                <span class="badge bg-success">Config Version: v{{ $settings->config_version }}</span>
                <select name="admob_status" id="admobStatusSelect" class="form-select form-select-sm bg-dark text-white border-secondary" style="width: 140px;">
                    <option value="enabled" {{ $settings->admob_status === 'enabled' ? 'selected' : '' }}>🟢 Master ON</option>
                    <option value="disabled" {{ $settings->admob_status === 'disabled' ? 'selected' : '' }}>🔴 Master OFF</option>
                </select>
            </div>
        </div>
        <div class="card-body p-4">
            <div class="row g-4">
                <!-- Row 1: App ID & Banner ID -->
                <div class="col-12 col-md-6">
                    <label class="form-label small fw-semibold text-secondary">AdMob App ID</label>
                    <input type="text" name="admob_app_id" id="admobAppId" class="form-control" value="{{ $settings->admob_app_id }}" placeholder="ca-app-pub-XXXXXXXXXXXXXXXX~YYYYYYYYYY">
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

                @php($adsCfg = $config->ads_config ?? [])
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

            <!-- Crucial Trigger & Delay Controls (START Button Delay) -->
            <div class="border-top border-secondary-subtle my-4 pt-4">
                <h6 class="fw-bold text-white mb-3"><i class="fa-solid fa-stopwatch text-warning me-2"></i> Ad Timing & Delay Settings</h6>
                <div class="row g-3">
                    <div class="col-12 col-md-6">
                        <label class="form-label small fw-semibold text-secondary mb-1">START Button Click Ad Delay (Seconds)</label>
                        <div class="input-group">
                            <span class="input-group-text bg-dark text-white border-secondary"><i class="fa-regular fa-clock"></i></span>
                            <input type="number" name="ad_delay_seconds" id="adDelaySeconds" class="form-control font-monospace fw-bold" value="{{ $settings->ad_delay_seconds ?? 3 }}" min="1" max="15">
                            <span class="input-group-text bg-dark text-secondary border-secondary">Seconds</span>
                        </div>
                        <small class="text-info" style="font-size: 0.75rem;">
                            <i class="fa-solid fa-circle-info me-1"></i> স্টার্ট বাটনে ক্লিক করার কত সেকেন্ড পরে বিজ্ঞাপন আসবে (ডিফল্ট: ২ বা ৩ সেকেন্ড)। সাথে সাথে যেন অ্যাড না আসে।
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
            </div>

            <!-- Full-width Green Save Button -->
            <div class="mt-4">
                <button type="submit" class="btn btn-success w-100 py-3 fw-bold fs-6 shadow-sm" style="background-color: #2e7d32; border-color: #2e7d32;">
                    <i class="fa-regular fa-circle-check me-2"></i> Save App & AdMob Settings
                </button>
            </div>
        </div>
    </div>
</form>

<!-- Live API Output Status -->
<div class="card bg-body-tertiary border-secondary-subtle shadow-sm">
    <div class="card-header bg-transparent border-secondary-subtle py-3 d-flex justify-content-between align-items-center">
        <h6 class="mb-0 fw-bold"><i class="fa-solid fa-code text-info me-2"></i>Live Dynamic Output for Flutter App (<code>GET /api/v1/config/sync</code> & <code>POST /api/v1/init</code>)</h6>
    </div>
    <div class="card-body p-0">
        <pre class="m-0 p-3 bg-dark text-success font-monospace small" style="max-height: 250px; overflow-y: auto;">{
  "admob": {
    "app_id": "{{ $settings->admob_app_id }}",
    "banner": "{{ $settings->admob_banner_id }}",
    "interstitial": "{{ $settings->admob_interstitial_id }}",
    "rewarded": "{{ $settings->admob_rewarded_id }}",
    "native": "{{ $settings->admob_native_id }}",
    "app_open": "{{ $settings->admob_app_open_id }}",
    "status": "{{ $settings->admob_status }}",
    "banner_enabled": {{ $settings->admob_banner_enabled ? 'true' : 'false' }},
    "interstitial_enabled": {{ $settings->admob_interstitial_enabled ? 'true' : 'false' }},
    "rewarded_enabled": {{ $settings->admob_rewarded_enabled ? 'true' : 'false' }},
    "native_enabled": {{ $settings->admob_native_enabled ? 'true' : 'false' }},
    "app_open_enabled": {{ $settings->admob_app_open_enabled ? 'true' : 'false' }},
    "ad_delay_seconds": {{ $settings->ad_delay_seconds ?? 3 }}
  }
}</pre>
    </div>
</div>
@endsection

@section('scripts')
<script>
    // Fill Google Official Test Ad IDs
    document.getElementById('btnFillSampleAds').addEventListener('click', function() {
        document.getElementById('admobAppId').value = 'ca-app-pub-3940256099942544~3347511713';
        document.getElementById('bannerId').value = 'ca-app-pub-3940256099942544/6300978111';
        document.getElementById('interstitialId').value = 'ca-app-pub-3940256099942544/1033173712';
        document.getElementById('rewardedId').value = 'ca-app-pub-3940256099942544/5224354917';
        document.getElementById('nativeId').value = 'ca-app-pub-3940256099942544/2247696110';
        document.getElementById('appOpenId').value = 'ca-app-pub-3940256099942544/9257390301';
        document.getElementById('admobStatusSelect').value = 'enabled';
        document.getElementById('adDelaySeconds').value = '3';

        Swal.fire({
            icon: 'success',
            title: 'Sample Test IDs Filled',
            text: 'All AdMob test IDs have been filled. Click "Save App & AdMob Settings" to save.',
            timer: 2000,
            showConfirmButton: false,
        });
    });

    // Enable all switches
    document.getElementById('btnEnableAll').addEventListener('click', function() {
        document.getElementById('bannerSwitch').checked = true;
        document.getElementById('interstitialSwitch').checked = true;
        document.getElementById('rewardedSwitch').checked = true;
        document.getElementById('nativeSwitch').checked = true;
        document.getElementById('appOpenSwitch').checked = true;
        document.getElementById('admobStatusSelect').value = 'enabled';
    });

    // Disable all switches
    document.getElementById('btnDisableAll').addEventListener('click', function() {
        document.getElementById('bannerSwitch').checked = false;
        document.getElementById('interstitialSwitch').checked = false;
        document.getElementById('rewardedSwitch').checked = false;
        document.getElementById('nativeSwitch').checked = false;
        document.getElementById('appOpenSwitch').checked = false;
        document.getElementById('admobStatusSelect').value = 'disabled';
    });
</script>
@endsection
