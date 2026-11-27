<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Device;
use App\Models\DeviceSession;
use App\Models\SystemLog;

class DeviceController extends Controller
{
    public function index()
    {
        $devices = Device::with('session')->latest()->paginate(20);
        $totalBlocked = Device::where('is_blocked', true)->count();
        $totalVip = Device::where('is_vip', true)->count();

        return view('admin.devices.index', compact('devices', 'totalBlocked', 'totalVip'));
    }

    public function toggleBlock(Device $device)
    {
        $device->is_blocked = !$device->is_blocked;
        $device->save();

        $action = $device->is_blocked ? 'blocked' : 'unblocked';
        SystemLog::log('admin', "Device HWID {$device->hwid} was {$action}", 'warning');

        return redirect()->route('admin.devices.index')
            ->with('success', "Device has been {$action} successfully.");
    }

    public function toggleVip(Device $device)
    {
        $device->is_vip = !$device->is_vip;
        $device->save();

        $action = $device->is_vip ? 'granted VIP status' : 'revoked from VIP';
        return redirect()->route('admin.devices.index')
            ->with('success', "Device {$action}.");
    }

    public function addTime(Request $request, Device $device)
    {
        $hours = (int) $request->input('hours', 24);

        $session = DeviceSession::firstOrCreate(
            ['hwid' => $device->hwid],
            ['remaining_seconds' => 7200, 'last_synced_at' => now()]
        );

        $session->addMinutes($hours * 60);

        return redirect()->route('admin.devices.index')
            ->with('success', "Added {$hours} hours to device {$device->hwid}.");
    }
}
