@extends('layouts.admin')

@section('title', 'Privacy Policy & App Theme Management')

@section('content')
<div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between mb-4 gap-3">
    <div>
        <h3 class="fw-bold mb-1">Privacy Policy & Mobile App Appearance</h3>
        <p class="text-secondary small mb-0">Edit your official Privacy Policy, Terms, and dynamically change your Flutter app color theme from here.</p>
    </div>
</div>

<!-- 1. Live Public URLs for Play Store Card -->
<div class="card bg-body-tertiary border-secondary-subtle shadow-sm mb-4">
    <div class="card-header bg-transparent border-secondary-subtle py-3">
        <h6 class="mb-0 fw-bold"><i class="fa-solid fa-link text-info me-2"></i>Generated Live Public Links (Google Play Store Ready)</h6>
    </div>
    <div class="card-body p-4">
        <div class="row g-3">
            <div class="col-12 col-md-6">
                <label class="form-label small fw-semibold text-secondary">Public Privacy Policy URL</label>
                <div class="input-group">
                    <input type="text" class="form-control font-monospace" id="privacyUrlInput" value="{{ $privacyUrl }}" readonly>
                    <button class="btn btn-outline-info" type="button" onclick="copyLink('privacyUrlInput')">
                        <i class="fa-solid fa-copy me-1"></i> Copy
                    </button>
                    <a href="{{ $privacyUrl }}" target="_blank" class="btn btn-primary">
                        <i class="fa-solid fa-arrow-up-right-from-square me-1"></i> Open Web
                    </a>
                </div>
                <small class="text-secondary" style="font-size: 0.72rem;">Submit this exact URL into Google Play Console Privacy Policy section.</small>
            </div>

            <div class="col-12 col-md-6">
                <label class="form-label small fw-semibold text-secondary">Public Terms of Service URL</label>
                <div class="input-group">
                    <input type="text" class="form-control font-monospace" id="termsUrlInput" value="{{ $termsUrl }}" readonly>
                    <button class="btn btn-outline-info" type="button" onclick="copyLink('termsUrlInput')">
                        <i class="fa-solid fa-copy me-1"></i> Copy
                    </button>
                    <a href="{{ $termsUrl }}" target="_blank" class="btn btn-primary">
                        <i class="fa-solid fa-arrow-up-right-from-square me-1"></i> Open Web
                    </a>
                </div>
                <small class="text-secondary" style="font-size: 0.72rem;">Public terms and conditions webpage.</small>
            </div>
        </div>
    </div>
</div>

<form action="{{ route('admin.legal.update') }}" method="POST">
    @csrf

    <!-- 2. Remote App Color & Design Control Card -->
    <div class="card bg-body-tertiary border-secondary-subtle shadow-sm mb-4">
        <div class="card-header bg-transparent border-secondary-subtle py-3">
            <h6 class="mb-0 fw-bold"><i class="fa-solid fa-palette text-warning me-2"></i>Remote Mobile App Color & Design Sync</h6>
        </div>
        <div class="card-body p-4">
            <p class="small text-secondary mb-3">When you change the theme color here, the mobile app's top app bar, buttons, highlights, and borders dynamically update automatically!</p>
            
            <div class="row g-4 align-items-center">
                <div class="col-12 col-md-6">
                    <label class="form-label small fw-semibold text-secondary mb-2">Preset Brand Colors</label>
                    <div class="d-flex gap-2 flex-wrap" id="colorPresets">
                        <button type="button" class="btn p-0 rounded-circle border border-2 border-white shadow-sm" style="width: 38px; height: 38px; background-color: #43A047;" onclick="setColor('#43A047')" title="Emerald Green"></button>
                        <button type="button" class="btn p-0 rounded-circle border border-2 border-white shadow-sm" style="width: 38px; height: 38px; background-color: #7C3AED;" onclick="setColor('#7C3AED')" title="Royal Purple"></button>
                        <button type="button" class="btn p-0 rounded-circle border border-2 border-white shadow-sm" style="width: 38px; height: 38px; background-color: #2563EB;" onclick="setColor('#2563EB')" title="Ocean Blue"></button>
                        <button type="button" class="btn p-0 rounded-circle border border-2 border-white shadow-sm" style="width: 38px; height: 38px; background-color: #D97706;" onclick="setColor('#D97706')" title="Sunset Amber"></button>
                        <button type="button" class="btn p-0 rounded-circle border border-2 border-white shadow-sm" style="width: 38px; height: 38px; background-color: #DC2626;" onclick="setColor('#DC2626')" title="Crimson Red"></button>
                    </div>
                </div>

                <div class="col-12 col-md-3">
                    <label class="form-label small fw-semibold text-secondary">Active Hex Color Code</label>
                    <div class="input-group">
                        <input type="color" class="form-control form-control-color" id="colorPicker" value="{{ $config->theme_color ?? '#43A047' }}" onchange="document.getElementById('themeColorInput').value = this.value">
                        <input type="text" name="theme_color" id="themeColorInput" class="form-control font-monospace" value="{{ $config->theme_color ?? '#43A047' }}" required>
                    </div>
                </div>

                <div class="col-12 col-md-3">
                    <label class="form-label small fw-semibold text-secondary">Dark Mode by Default</label>
                    <div class="form-check form-switch mt-2">
                        <input class="form-check-input" type="checkbox" name="theme_dark_mode" id="darkSw" value="1" {{ !empty($config->theme_dark_mode) ? 'checked' : '' }}>
                        <label class="form-check-label small fw-semibold text-white" for="darkSw">Enable Dark Theme</label>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- 3. Policy & Terms Content Card -->
    <div class="card bg-body-tertiary border-secondary-subtle shadow-sm mb-4">
        <div class="card-header bg-transparent border-secondary-subtle py-3">
            <h6 class="mb-0 fw-bold"><i class="fa-solid fa-file-pen text-success me-2"></i>Privacy Policy & Terms Editor</h6>
        </div>
        <div class="card-body p-4">
            <div class="mb-4">
                <label class="form-label small fw-semibold text-secondary">Privacy Policy Content (Shows in mobile app & web URL)</label>
                <textarea name="privacy_policy" class="form-control font-monospace small" rows="8" required>{{ $config->privacy_policy ?: \App\Services\RemoteConfigService::getDefaultPrivacyPolicy() }}</textarea>
                <small class="text-secondary" style="font-size: 0.72rem;">Editing this updates both the in-app Privacy Policy dialog and the public web page.</small>
            </div>

            <div class="mb-4">
                <label class="form-label small fw-semibold text-secondary">Terms and Conditions Content</label>
                <textarea name="terms_conditions" class="form-control font-monospace small" rows="7" required>{{ $config->terms_conditions ?: \App\Services\RemoteConfigService::getDefaultTerms() }}</textarea>
            </div>
        </div>
    </div>

    <!-- 4. Developer Information & Admin Support Contacts (Syncs to Mobile Drawer) -->
    <div class="card bg-body-tertiary border-secondary-subtle shadow-sm mb-4">
        <div class="card-header bg-transparent border-secondary-subtle py-3">
            <h6 class="mb-0 fw-bold"><i class="fa-solid fa-address-card text-primary me-2"></i>Developer Profile & User Support Contacts (Navigation Drawer Sync)</h6>
        </div>
        <div class="card-body p-4">
            <p class="small text-secondary mb-3">These details are automatically synced to the Flutter mobile application's Navigation Drawer. Users can view the developer's name, visit the developer's Facebook profile with a single tap, and contact support directly via WhatsApp or Telegram.</p>

            <div class="row g-3">
                <div class="col-12 col-md-6">
                    <label class="form-label small fw-semibold text-secondary">Developer Name</label>
                    <div class="input-group">
                        <span class="input-group-text bg-dark border-secondary-subtle text-info"><i class="fa-solid fa-code"></i></span>
                        <input type="text" name="developer_name" class="form-control" value="{{ $config->developer_name ?? 'Nazmul Islam' }}" placeholder="Developer Name">
                    </div>
                    <small class="text-secondary" style="font-size: 0.72rem;">Displayed at the top of the mobile app Navigation Drawer.</small>
                </div>

                <div class="col-12 col-md-6">
                    <label class="form-label small fw-semibold text-secondary">Developer Facebook Profile / Page URL</label>
                    <div class="input-group">
                        <span class="input-group-text bg-dark border-secondary-subtle text-primary"><i class="fa-brands fa-facebook-f"></i></span>
                        <input type="url" name="developer_facebook" class="form-control" value="{{ $config->developer_facebook ?? 'https://facebook.com' }}" placeholder="https://facebook.com/your-username">
                    </div>
                    <small class="text-secondary" style="font-size: 0.72rem;">Tapping the developer item in the app drawer will open this link in the Facebook app / browser.</small>
                </div>

                <div class="col-12 col-md-4">
                    <label class="form-label small fw-semibold text-secondary">Admin Support WhatsApp</label>
                    <div class="input-group">
                        <span class="input-group-text bg-dark border-secondary-subtle text-success"><i class="fa-brands fa-whatsapp"></i></span>
                        <input type="text" name="admin_whatsapp" class="form-control" value="{{ $config->admin_whatsapp ?? '+8801700000000' }}" placeholder="+8801700000000 or https://wa.me/...">
                    </div>
                    <small class="text-secondary" style="font-size: 0.72rem;">Users can tap to chat with admin on WhatsApp.</small>
                </div>

                <div class="col-12 col-md-4">
                    <label class="form-label small fw-semibold text-secondary">Admin Support Telegram</label>
                    <div class="input-group">
                        <span class="input-group-text bg-dark border-secondary-subtle text-info"><i class="fa-brands fa-telegram"></i></span>
                        <input type="text" name="admin_telegram" class="form-control" value="{{ $config->admin_telegram ?? 'https://t.me/mrtunnelvpn' }}" placeholder="https://t.me/username">
                    </div>
                    <small class="text-secondary" style="font-size: 0.72rem;">Users can tap to join Telegram channel or chat.</small>
                </div>

                <div class="col-12 col-md-4">
                    <label class="form-label small fw-semibold text-secondary">Admin Support Email</label>
                    <div class="input-group">
                        <span class="input-group-text bg-dark border-secondary-subtle text-danger"><i class="fa-solid fa-envelope"></i></span>
                        <input type="email" name="admin_email" class="form-control" value="{{ $config->admin_email ?? 'support@mrtunnelvpn.com' }}" placeholder="support@mrtunnelvpn.com">
                    </div>
                    <small class="text-secondary" style="font-size: 0.72rem;">Official support email for client correspondence.</small>
                </div>
            </div>

            <!-- Submit Button -->
            <div class="mt-4 pt-2">
                <button type="submit" class="btn btn-success py-3 px-5 fw-bold shadow-sm" style="background-color: #2e7d32; border-color: #2e7d32;">
                    <i class="fa-solid fa-cloud-arrow-up me-2"></i> Save & Publish All Changes
                </button>
            </div>
        </div>
    </div>
</form>
@endsection

@section('scripts')
<script>
    function setColor(color) {
        document.getElementById('themeColorInput').value = color;
        document.getElementById('colorPicker').value = color;
    }

    function copyLink(inputId) {
        const copyText = document.getElementById(inputId);
        copyText.select();
        copyText.setSelectionRange(0, 99999);
        navigator.clipboard.writeText(copyText.value);
        Swal.fire({
            icon: 'success',
            title: 'Copied!',
            text: 'Link copied to clipboard: ' + copyText.value,
            timer: 1500,
            showConfirmButton: false,
        });
    }
</script>
@endsection
