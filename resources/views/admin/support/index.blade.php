@extends('layouts.admin')

@section('title', 'Developer & Support Channels')

@section('content')
<div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between mb-4 gap-3">
    <div>
        <h3 class="fw-bold mb-1"><i class="fa-solid fa-address-card text-info me-2"></i>Developer Profile & Support Contacts</h3>
        <p class="text-secondary small mb-0">Set your Developer Name, Facebook ID, Admin WhatsApp & Telegram contacts. These sync live to the mobile app Navigation Drawer.</p>
    </div>
</div>

<div class="row g-4">
    <!-- Left Column: Form Settings -->
    <div class="col-12 col-lg-8">
        <form action="{{ route('admin.support.update') }}" method="POST">
            @csrf

            <!-- 1. Developer Information Card -->
            <div class="card bg-body-tertiary border-secondary-subtle shadow-sm mb-4">
                <div class="card-header bg-transparent border-secondary-subtle py-3 d-flex align-items-center justify-content-between">
                    <h6 class="mb-0 fw-bold"><i class="fa-solid fa-code text-primary me-2"></i>Developer Identification</h6>
                    <span class="badge bg-primary-subtle text-primary border border-primary-subtle">App Drawer Header</span>
                </div>
                <div class="card-body p-4">
                    <div class="row g-3">
                        <div class="col-12 col-md-6">
                            <label class="form-label small fw-semibold text-secondary">Developer Name</label>
                            <div class="input-group">
                                <span class="input-group-text bg-dark border-secondary-subtle text-info"><i class="fa-solid fa-user-gear"></i></span>
                                <input type="text" name="developer_name" class="form-control" value="{{ old('developer_name', $config->developer_name ?? 'Nazmul Islam') }}" required placeholder="e.g. Nazmul Islam">
                            </div>
                            <small class="text-secondary" style="font-size: 0.72rem;">Shown in bold at the top of the mobile app drawer.</small>
                        </div>

                        <div class="col-12 col-md-6">
                            <label class="form-label small fw-semibold text-secondary">Developer Facebook Profile / Page URL</label>
                            <div class="input-group">
                                <span class="input-group-text bg-dark border-secondary-subtle text-primary"><i class="fa-brands fa-facebook-f"></i></span>
                                <input type="url" name="developer_facebook" id="fbInput" class="form-control" value="{{ old('developer_facebook', $config->developer_facebook ?? 'https://facebook.com') }}" required placeholder="https://facebook.com/your-username">
                                <a href="{{ $config->developer_facebook ?? 'https://facebook.com' }}" target="_blank" class="btn btn-outline-primary" id="fbTestBtn">
                                    <i class="fa-solid fa-arrow-up-right-from-square"></i> Test
                                </a>
                            </div>
                            <small class="text-secondary" style="font-size: 0.72rem;">Clicking the Facebook button in the mobile app opens this URL directly.</small>
                        </div>
                    </div>
                </div>
            </div>

            <!-- 2. Admin Support Channels Card -->
            <div class="card bg-body-tertiary border-secondary-subtle shadow-sm mb-4">
                <div class="card-header bg-transparent border-secondary-subtle py-3 d-flex align-items-center justify-content-between">
                    <h6 class="mb-0 fw-bold"><i class="fa-solid fa-headset text-success me-2"></i>Admin Customer Support Lines</h6>
                    <span class="badge bg-success-subtle text-success border border-success-subtle">Instant Messaging</span>
                </div>
                <div class="card-body p-4">
                    <div class="row g-3">
                        <!-- WhatsApp -->
                        <div class="col-12 col-md-6">
                            <label class="form-label small fw-semibold text-secondary">Admin Support WhatsApp</label>
                            <div class="input-group">
                                <span class="input-group-text bg-dark border-secondary-subtle text-success"><i class="fa-brands fa-whatsapp"></i></span>
                                <input type="text" name="admin_whatsapp" class="form-control" value="{{ old('admin_whatsapp', $config->admin_whatsapp ?? '+8801700000000') }}" required placeholder="+8801700000000 or https://wa.me/...">
                                @php
                                    $cleanWa = preg_replace('/[^0-9]/', '', $config->admin_whatsapp ?? '');
                                    $waLink = str_starts_with($config->admin_whatsapp ?? '', 'http') ? ($config->admin_whatsapp) : "https://wa.me/{$cleanWa}";
                                @endphp
                                <a href="{{ $waLink }}" target="_blank" class="btn btn-outline-success">
                                    <i class="fa-solid fa-comment-dots"></i> Chat
                                </a>
                            </div>
                            <small class="text-secondary" style="font-size: 0.72rem;">Direct one-tap chat button in drawer & support modal.</small>
                        </div>

                        <!-- Telegram -->
                        <div class="col-12 col-md-6">
                            <label class="form-label small fw-semibold text-secondary">Admin Support Telegram</label>
                            <div class="input-group">
                                <span class="input-group-text bg-dark border-secondary-subtle text-info"><i class="fa-brands fa-telegram"></i></span>
                                <input type="text" name="admin_telegram" class="form-control" value="{{ old('admin_telegram', $config->admin_telegram ?? 'https://t.me/mrtunnelvpn') }}" required placeholder="https://t.me/username">
                                <a href="{{ $config->admin_telegram ?? 'https://t.me/mrtunnelvpn' }}" target="_blank" class="btn btn-outline-info">
                                    <i class="fa-solid fa-paper-plane"></i> Visit
                                </a>
                            </div>
                            <small class="text-secondary" style="font-size: 0.72rem;">Telegram channel or direct admin contact link.</small>
                        </div>

                        <!-- Email -->
                        <div class="col-12">
                            <label class="form-label small fw-semibold text-secondary">Admin Support Email</label>
                            <div class="input-group">
                                <span class="input-group-text bg-dark border-secondary-subtle text-danger"><i class="fa-solid fa-envelope"></i></span>
                                <input type="email" name="admin_email" class="form-control" value="{{ old('admin_email', $config->admin_email ?? 'support@mrtunnelvpn.com') }}" required placeholder="support@mrtunnelvpn.com">
                            </div>
                            <small class="text-secondary" style="font-size: 0.72rem;">Email address for inquiries and Play Store developer contact.</small>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Submit Button -->
            <button type="submit" class="btn btn-success py-3 px-5 fw-bold shadow-sm" style="background-color: #2e7d32; border-color: #2e7d32;">
                <i class="fa-solid fa-cloud-arrow-up me-2"></i> Save & Sync to Mobile App
            </button>
        </form>
    </div>

    <!-- Right Column: Mobile Drawer Simulation Preview -->
    <div class="col-12 col-lg-4">
        <div class="card bg-body-tertiary border-secondary-subtle shadow-sm sticky-top" style="top: 85px;">
            <div class="card-header bg-transparent border-secondary-subtle py-3">
                <h6 class="mb-0 fw-bold"><i class="fa-solid fa-mobile-screen text-warning me-2"></i>Live Mobile App Preview</h6>
            </div>
            <div class="card-body p-3">
                <p class="small text-secondary mb-3">This is how your information appears at the top of the Flutter app's Navigation Drawer:</p>

                <!-- Phone Frame Simulation -->
                <div class="border border-secondary-subtle rounded-3 p-3 text-white" style="background: linear-gradient(180deg, #2e7d32 0%, #1b5e20 100%);">
                    <!-- App Title -->
                    <div class="d-flex align-items-center gap-2 mb-3">
                        <div class="rounded-circle bg-white text-success d-flex align-items-center justify-content-center fw-bold" style="width: 36px; height: 36px; font-size: 18px;">
                            <i class="fa-solid fa-shield-halved"></i>
                        </div>
                        <div>
                            <div class="fw-bold" style="font-size: 0.95rem;">MK Tunnel VPN</div>
                            <div class="text-white-50" style="font-size: 0.7rem;">v1.0.0 (Build 2026)</div>
                        </div>
                    </div>

                    <!-- Developer Card Preview -->
                    <div class="rounded-2 p-2 mb-2 d-flex align-items-center justify-content-between" style="background: rgba(0,0,0,0.3); border: 1px solid rgba(255,255,255,0.15);">
                        <div class="d-flex align-items-center gap-2">
                            <div class="rounded-circle bg-white text-dark d-flex align-items-center justify-content-center" style="width: 28px; height: 28px; font-size: 12px;">
                                <i class="fa-solid fa-code"></i>
                            </div>
                            <div>
                                <div style="font-size: 0.65rem; color: #86efac; font-weight: 800; letter-spacing: 0.5px;">DEVELOPER</div>
                                <div class="fw-bold" style="font-size: 0.8rem;">{{ $config->developer_name ?? 'Nazmul Islam' }}</div>
                            </div>
                        </div>
                        <span class="badge bg-primary px-2 py-1" style="font-size: 0.7rem;">
                            <i class="fa-brands fa-facebook-f me-1"></i> Facebook
                        </span>
                    </div>

                    <!-- WhatsApp & Telegram Buttons Preview -->
                    <div class="row g-2">
                        <div class="col-6">
                            <div class="rounded-2 p-1 text-center fw-bold text-white shadow-sm" style="background-color: #25d366; font-size: 0.72rem;">
                                <i class="fa-brands fa-whatsapp me-1"></i> WhatsApp
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="rounded-2 p-1 text-center fw-bold text-white shadow-sm" style="background-color: #0088cc; font-size: 0.72rem;">
                                <i class="fa-brands fa-telegram me-1"></i> Telegram
                            </div>
                        </div>
                    </div>
                </div>

                <div class="mt-3 text-center">
                    <span class="badge bg-success-subtle text-success small">
                        <i class="fa-solid fa-circle-check me-1"></i> Instant Cloud Sync Enabled
                    </span>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
