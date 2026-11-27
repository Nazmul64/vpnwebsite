<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\AppConfig;
use App\Models\SystemLog;

class SupportContactController extends Controller
{
    /**
     * Display the Developer & Support Contacts management page
     */
    public function index()
    {
        $config = AppConfig::first() ?? AppConfig::create([
            'app_name' => 'MR Tunnel VPN',
            'version_number' => 1,
            'developer_name' => 'Nazmul Islam',
            'developer_facebook' => 'https://facebook.com',
            'admin_whatsapp' => '+8801700000000',
            'admin_telegram' => 'https://t.me/mrtunnelvpn',
            'admin_email' => 'support@mrtunnelvpn.com',
        ]);

        return view('admin.support.index', compact('config'));
    }

    /**
     * Update Developer Profile & Admin Support Channels
     */
    public function update(Request $request)
    {
        $request->validate([
            'developer_name' => 'required|string|max:100',
            'developer_facebook' => 'required|url|max:255',
            'admin_whatsapp' => 'required|string|max:100',
            'admin_telegram' => 'required|string|max:255',
            'admin_email' => 'required|email|max:100',
        ]);

        $config = AppConfig::first() ?? new AppConfig();
        $config->developer_name = $request->input('developer_name');
        $config->developer_facebook = $request->input('developer_facebook');
        $config->admin_whatsapp = $request->input('admin_whatsapp');
        $config->admin_telegram = $request->input('admin_telegram');
        $config->admin_email = $request->input('admin_email');
        $config->version_number = ($config->version_number ?? 1) + 1;
        $config->save();

        SystemLog::log('admin', "Updated Developer Profile ({$config->developer_name}) & Admin Support contacts (WhatsApp, Telegram, Email). App Config v{$config->version_number}", 'info');

        return redirect()->route('admin.support.index')
            ->with('success', 'Developer details, Facebook link, WhatsApp & Telegram contacts successfully updated and synced to the mobile app!');
    }
}
