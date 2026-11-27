<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Models\AppSetting;
use App\Models\CloudflareSetting;
use App\Models\AppConfig;
use App\Models\SystemLog;

class SettingController extends Controller
{
    public function index()
    {
        $settings = AppSetting::all()->pluck('value', 'key');
        $cf = CloudflareSetting::first();
        $config = AppConfig::first();

        return view('admin.settings.index', compact('settings', 'cf', 'config'));
    }

    public function update(Request $request)
    {
        $data = $request->except(['_token', 'current_password', 'new_password', 'new_password_confirmation']);

        foreach ($data as $key => $value) {
            AppSetting::set($key, $value);
        }

        SystemLog::log('admin', 'System settings updated.', 'info');

        return redirect()->route('admin.settings.index')
            ->with('success', 'System settings saved successfully.');
    }

    public function changePassword(Request $request)
    {
        $request->validate([
            'current_password' => 'required',
            'new_password' => 'required|min:8|confirmed',
        ]);

        $admin = auth('admin')->user();

        if (!Hash::check($request->current_password, $admin->password)) {
            return back()->withErrors(['current_password' => 'Current password does not match.']);
        }

        $admin->update(['password' => Hash::make($request->new_password)]);

        SystemLog::log('admin', "Administrator password changed for {$admin->username}.", 'warning');

        return redirect()->route('admin.settings.index')
            ->with('success', 'Password updated successfully.');
    }
}
