<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\AppConfig;
use App\Services\RemoteConfigService;
use App\Models\SystemLog;

class LegalController extends Controller
{
    /**
     * Public Privacy Policy Web Page (For Google Play Store submission & browser viewing)
     */
    public function privacy()
    {
        $config = AppConfig::first();
        $appName = $config?->app_name ?? 'MR Tunnel VPN';
        $policyText = $config?->privacy_policy ?: RemoteConfigService::getDefaultPrivacyPolicy();

        return view('legal.privacy', compact('appName', 'policyText', 'config'));
    }

    /**
     * Public Terms of Service Web Page
     */
    public function terms()
    {
        $config = AppConfig::first();
        $appName = $config?->app_name ?? 'MR Tunnel VPN';
        $termsText = $config?->terms_conditions ?: RemoteConfigService::getDefaultTerms();

        return view('legal.terms', compact('appName', 'termsText', 'config'));
    }

    /**
     * Admin: Privacy & Legal Management Page
     */
    public function adminIndex()
    {
        $config = AppConfig::first() ?? AppConfig::create([
            'app_name' => 'MR Tunnel VPN',
            'version_number' => 1,
            'theme_color' => '#43A047',
        ]);

        $privacyUrl = url('/privacy-policy');
        $termsUrl = url('/terms-and-conditions');

        return view('admin.legal.index', compact('config', 'privacyUrl', 'termsUrl'));
    }

    /**
     * Admin: Update Privacy Policy, Terms, and Remote Theme Color
     */
    public function adminUpdate(Request $request)
    {
        $request->validate([
            'privacy_policy' => 'required|string',
            'terms_conditions' => 'required|string',
            'theme_color' => 'required|string|max:20',
            'developer_name' => 'nullable|string|max:100',
            'developer_facebook' => 'nullable|string|max:255',
            'admin_whatsapp' => 'nullable|string|max:100',
            'admin_telegram' => 'nullable|string|max:255',
            'admin_email' => 'nullable|string|max:100',
        ]);

        $config = AppConfig::first() ?? new AppConfig();
        $config->privacy_policy = $request->input('privacy_policy');
        $config->terms_conditions = $request->input('terms_conditions');
        $config->theme_color = $request->input('theme_color');
        $config->theme_dark_mode = $request->boolean('theme_dark_mode');

        if ($request->has('developer_name')) {
            $config->developer_name = $request->input('developer_name');
        }
        if ($request->has('developer_facebook')) {
            $config->developer_facebook = $request->input('developer_facebook');
        }
        if ($request->has('admin_whatsapp')) {
            $config->admin_whatsapp = $request->input('admin_whatsapp');
        }
        if ($request->has('admin_telegram')) {
            $config->admin_telegram = $request->input('admin_telegram');
        }
        if ($request->has('admin_email')) {
            $config->admin_email = $request->input('admin_email');
        }

        $config->version_number = ($config->version_number ?? 1) + 1;
        $config->save();

        SystemLog::log('admin', "Updated Legal, Theme, Developer & Support Contact info. App Config v{$config->version_number}", 'info');

        return redirect()->route('admin.legal.index')
            ->with('success', 'Privacy Policy, App Theme, Developer Info, and Support Contacts updated and published live!');
    }
}
