@extends('layouts.admin')

@section('title', 'Google AdMob Configuration')

@section('content')
<div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between mb-4 gap-3">
    <div>
        <h3 class="fw-bold mb-1">Google AdMob Configuration</h3>
        <p class="text-secondary small mb-0">Control all AdMob ad units individually. Turn on or off any specific ad format for your mobile VPN app.</p>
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

<form action="{{ route('admin.ads.update') }}" method="POST">
    @csrf

    <!-- Card matching user's exact UI design -->
    <div class="card bg-body-tertiary border-secondary-subtle shadow-sm mb-4">
        <div class="card-header bg-dark border-secondary-subtle py-3">
            <h5 class="mb-0 fw-bold text-white d-flex align-items-center">
                <i class="fa-brands fa-google text-primary me-2 fs-4"></i> Google AdMob Configuration
            </h5>
        </div>
        <div class="card-body p-4">
            <div class="row g-4">
                <!-- Row 1: App ID & Banner ID -->
                <div class="col-12 col-md-6">
                    <label class="form-label small fw-semibold text-secondary">AdMob App ID</label>
                    <input type="text" name="admob_app_id" id="admobAppId" class="form-control" value="{{ $ads['admob_app_id'] ?? '' }}" placeholder="ca-app-pub-XXXXXXXXXXXXXXXX~YYYYYYYYYY">
                    <small class="text-secondary" style="font-size: 0.72rem;">Primary application ID from your Google AdMob dashboard</small>
                </div>

                <div class="col-12 col-md-6">
                    <div class="d-flex justify-content-between align-items-center mb-1">
                        <label class="form-label small fw-semibold text-secondary mb-0">AdMob Banner ID</label>
                        <div class="form-check form-switch mb-0">
                            <input class="form-check-input" type="checkbox" name="banner_enabled" id="bannerSwitch" value="1" {{ !empty($ads['banner_enabled']) ? 'checked' : '' }}>
                            <label class="form-check-label small fw-semibold text-white" for="bannerSwitch">Active</label>
                        </div>
                    </div>
                    <input type="text" name="admob_banner_id" id="bannerId" class="form-control font-monospace" value="{{ $ads['admob_banner_id'] ?? '' }}" placeholder="ca-app-pub-XXXXXXXXXXXXXXXX/YYYYYYYYYY">
                    <small class="text-secondary" style="font-size: 0.72rem;">Top/Bottom banner advertisements</small>
                </div>

                <!-- Row 2: Interstitial ID & Rewarded Interstitial ID -->
                <div class="col-12 col-md-6">
                    <div class="d-flex justify-content-between align-items-center mb-1">
                        <label class="form-label small fw-semibold text-secondary mb-0">AdMob Interstitial ID</label>
                        <div class="form-check form-switch mb-0">
                            <input class="form-check-input" type="checkbox" name="interstitial_enabled" id="interstitialSwitch" value="1" {{ !empty($ads['interstitial_enabled']) ? 'checked' : '' }}>
                            <label class="form-check-label small fw-semibold text-white" for="interstitialSwitch">Active</label>
                        </div>
                    </div>
                    <input type="text" name="admob_interstitial_id" id="interstitialId" class="form-control font-monospace" value="{{ $ads['admob_interstitial_id'] ?? '' }}" placeholder="ca-app-pub-XXXXXXXXXXXXXXXX/YYYYYYYYYY">
                    <small class="text-secondary" style="font-size: 0.72rem;">Full-screen interstitial popup shown on connect/disconnect</small>
                </div>

                <div class="col-12 col-md-6">
                    <div class="d-flex justify-content-between align-items-center mb-1">
                        <label class="form-label small fw-semibold text-secondary mb-0">AdMob Rewarded Interstitial ID</label>
                        <div class="form-check form-switch mb-0">
                            <input class="form-check-input" type="checkbox" name="rewarded_interstitial_enabled" id="rewardedInterstitialSwitch" value="1" {{ !empty($ads['rewarded_interstitial_enabled']) ? 'checked' : '' }}>
                            <label class="form-check-label small fw-semibold text-white" for="rewardedInterstitialSwitch">Active</label>
                        </div>
                    </div>
                    <input type="text" name="admob_rewarded_interstitial_id" id="rewardedInterstitialId" class="form-control font-monospace" value="{{ $ads['admob_rewarded_interstitial_id'] ?? '' }}" placeholder="ca-app-pub-XXXXXXXXXXXXXXXX/YYYYYYYYYY">
                    <small class="text-secondary" style="font-size: 0.72rem;">Rewarded interstitial video formats</small>
                </div>

                <!-- Row 3: Rewarded ID & Native ID -->
                <div class="col-12 col-md-6">
                    <div class="d-flex justify-content-between align-items-center mb-1">
                        <label class="form-label small fw-semibold text-secondary mb-0">AdMob Rewarded ID</label>
                        <div class="form-check form-switch mb-0">
                            <input class="form-check-input" type="checkbox" name="rewarded_enabled" id="rewardedSwitch" value="1" {{ !empty($ads['rewarded_enabled']) ? 'checked' : '' }}>
                            <label class="form-check-label small fw-semibold text-white" for="rewardedSwitch">Active</label>
                        </div>
                    </div>
                    <input type="text" name="admob_rewarded_id" id="rewardedId" class="form-control font-monospace" value="{{ $ads['admob_rewarded_id'] ?? '' }}" placeholder="ca-app-pub-XXXXXXXXXXXXXXXX/YYYYYYYYYY">
                    <small class="text-secondary" style="font-size: 0.72rem;">Full video ad for +2 Hours free VPN time bonus</small>
                </div>

                <div class="col-12 col-md-6">
                    <div class="d-flex justify-content-between align-items-center mb-1">
                        <label class="form-label small fw-semibold text-secondary mb-0">AdMob Native ID</label>
                        <div class="form-check form-switch mb-0">
                            <input class="form-check-input" type="checkbox" name="native_enabled" id="nativeSwitch" value="1" {{ !empty($ads['native_enabled']) ? 'checked' : '' }}>
                            <label class="form-check-label small fw-semibold text-white" for="nativeSwitch">Active</label>
                        </div>
                    </div>
                    <input type="text" name="admob_native_id" id="nativeId" class="form-control font-monospace" value="{{ $ads['admob_native_id'] ?? '' }}" placeholder="ca-app-pub-XXXXXXXXXXXXXXXX/YYYYYYYYYY">
                    <small class="text-secondary" style="font-size: 0.72rem;">Native integrated card advertisements</small>
                </div>

                <!-- Row 4: App Open ID & AdMob Status -->
                <div class="col-12 col-md-6">
                    <div class="d-flex justify-content-between align-items-center mb-1">
                        <label class="form-label small fw-semibold text-secondary mb-0">AdMob App Open ID</label>
                        <div class="form-check form-switch mb-0">
                            <input class="form-check-input" type="checkbox" name="app_open_enabled" id="appOpenSwitch" value="1" {{ !empty($ads['app_open_enabled']) ? 'checked' : '' }}>
                            <label class="form-check-label small fw-semibold text-white" for="appOpenSwitch">Active</label>
                        </div>
                    </div>
                    <input type="text" name="admob_app_open_id" id="appOpenId" class="form-control font-monospace" value="{{ $ads['admob_app_open_id'] ?? '' }}" placeholder="ca-app-pub-XXXXXXXXXXXXXXXX/YYYYYYYYYY">
                    <small class="text-secondary" style="font-size: 0.72rem;">Splash / Cold start full-screen ad</small>
                </div>

                <div class="col-12 col-md-6">
                    <label class="form-label small fw-semibold text-secondary">AdMob Status</label>
                    <select name="admob_status" id="admobStatusSelect" class="form-select">
                        <option value="disabled" {{ ($ads['admob_status'] ?? '') === 'disabled' ? 'selected' : '' }}>Disabled</option>
                        <option value="enabled" {{ ($ads['admob_status'] ?? '') === 'enabled' ? 'selected' : '' }}>Enabled</option>
                    </select>
                    <small class="text-secondary" style="font-size: 0.72rem;">Master switch: Disabled completely turns off all ads across the app</small>
                </div>
            </div>

            <!-- Granular Trigger Settings -->
            <div class="p-3 border rounded-3 bg-dark-subtle mt-4">
                <div class="row g-3 align-items-center">
                    <div class="col-12 col-md-4">
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" name="show_on_connect" id="tConn" value="1" {{ !empty($ads['show_on_connect']) ? 'checked' : '' }}>
                            <label class="form-check-label fw-bold text-white small" for="tConn">Show Ad When Customer Connects</label>
                        </div>
                    </div>
                    <div class="col-12 col-md-4">
                        <label class="form-label small fw-semibold text-secondary mb-1">Connect Ad Type</label>
                        <select name="connect_ad_type" class="form-select form-select-sm">
                            <option value="interstitial" {{ ($ads['connect_ad_type'] ?? '') === 'interstitial' ? 'selected' : '' }}>Interstitial Ad (Popup)</option>
                            <option value="rewarded" {{ ($ads['connect_ad_type'] ?? '') === 'rewarded' ? 'selected' : '' }}>Rewarded Video Ad (Full View)</option>
                            <option value="rewarded_interstitial" {{ ($ads['connect_ad_type'] ?? '') === 'rewarded_interstitial' ? 'selected' : '' }}>Rewarded Interstitial Ad</option>
                        </select>
                    </div>
                    <div class="col-12 col-md-4">
                        <label class="form-label small fw-semibold text-secondary mb-1">Rewarded Bonus Minutes</label>
                        <input type="number" name="reward_minutes" class="form-control form-control-sm" value="{{ $ads['reward_minutes'] ?? 120 }}" min="10" max="1440">
                    </div>
                </div>
            </div>

            <!-- Full-width Green Save Button exactly matching screenshot -->
            <div class="mt-4">
                <button type="submit" class="btn btn-success w-100 py-3 fw-bold fs-6 shadow-sm" style="background-color: #2e7d32; border-color: #2e7d32;">
                    <i class="fa-regular fa-circle-check me-2"></i> Save App Settings
                </button>
            </div>
        </div>
    </div>
</form>

<!-- Live API Output Status -->
<div class="card bg-body-tertiary border-secondary-subtle shadow-sm">
    <div class="card-header bg-transparent border-secondary-subtle py-3 d-flex justify-content-between align-items-center">
        <h6 class="mb-0 fw-bold"><i class="fa-solid fa-code text-info me-2"></i>Live Dynamic Output for Flutter Client</h6>
        <code>GET /api/v1/mobile/config</code>
    </div>
    <div class="card-body p-0">
        <pre class="m-0 p-3 bg-dark text-success font-monospace small" style="max-height: 220px; overflow-y: auto;">{
  "ads": {
    "admob_status": "{{ $ads['admob_status'] ?? 'enabled' }}",
    "admob_app_id": "{{ $ads['admob_app_id'] ?? '' }}",
    "admob_banner_id": "{{ $ads['admob_banner_id'] ?? '' }}",
    "admob_interstitial_id": "{{ $ads['admob_interstitial_id'] ?? '' }}",
    "admob_rewarded_interstitial_id": "{{ $ads['admob_rewarded_interstitial_id'] ?? '' }}",
    "admob_rewarded_id": "{{ $ads['admob_rewarded_id'] ?? '' }}",
    "admob_native_id": "{{ $ads['admob_native_id'] ?? '' }}",
    "admob_app_open_id": "{{ $ads['admob_app_open_id'] ?? '' }}",
    "banner_enabled": {{ !empty($ads['banner_enabled']) ? 'true' : 'false' }},
    "interstitial_enabled": {{ !empty($ads['interstitial_enabled']) ? 'true' : 'false' }},
    "rewarded_enabled": {{ !empty($ads['rewarded_enabled']) ? 'true' : 'false' }},
    "show_on_connect": {{ !empty($ads['show_on_connect']) ? 'true' : 'false' }}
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
        document.getElementById('rewardedInterstitialId').value = 'ca-app-pub-3940256099942544/5354046379';
        document.getElementById('rewardedId').value = 'ca-app-pub-3940256099942544/5224354917';
        document.getElementById('nativeId').value = 'ca-app-pub-3940256099942544/2247696110';
        document.getElementById('appOpenId').value = 'ca-app-pub-3940256099942544/9257390301';
        document.getElementById('admobStatusSelect').value = 'enabled';

        Swal.fire({
            icon: 'success',
            title: 'Sample Test IDs Filled',
            text: 'All AdMob test IDs have been filled. Click "Save App Settings" to save.',
            timer: 2000,
            showConfirmButton: false,
        });
    });

    // Enable all switches
    document.getElementById('btnEnableAll').addEventListener('click', function() {
        document.getElementById('bannerSwitch').checked = true;
        document.getElementById('interstitialSwitch').checked = true;
        document.getElementById('rewardedInterstitialSwitch').checked = true;
        document.getElementById('rewardedSwitch').checked = true;
        document.getElementById('nativeSwitch').checked = true;
        document.getElementById('appOpenSwitch').checked = true;
        document.getElementById('admobStatusSelect').value = 'enabled';
    });

    // Disable all switches
    document.getElementById('btnDisableAll').addEventListener('click', function() {
        document.getElementById('bannerSwitch').checked = false;
        document.getElementById('interstitialSwitch').checked = false;
        document.getElementById('rewardedInterstitialSwitch').checked = false;
        document.getElementById('rewardedSwitch').checked = false;
        document.getElementById('nativeSwitch').checked = false;
        document.getElementById('appOpenSwitch').checked = false;
        document.getElementById('admobStatusSelect').value = 'disabled';
    });
</script>
@endsection
