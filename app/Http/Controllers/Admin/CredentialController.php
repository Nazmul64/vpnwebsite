<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\VpnCredential;
use App\Models\CredentialHistory;
use App\Services\CredentialRotationService;

class CredentialController extends Controller
{
    protected CredentialRotationService $rotationService;

    public function __construct(CredentialRotationService $rotationService)
    {
        $this->rotationService = $rotationService;
    }

    public function index()
    {
        $this->rotationService->pruneExpiredGracePeriods();

        $credentials = VpnCredential::all();
        $history = CredentialHistory::with('credential')->latest()->take(20)->get();

        return view('admin.credentials.index', compact('credentials', 'history'));
    }

    public function rotate(Request $request, VpnCredential $credential)
    {
        $request->validate([
            'username' => 'required|string|max:50',
            'password' => 'required|string|max:50',
            'keep_old_active' => 'nullable|boolean',
            'grace_period_minutes' => 'nullable|integer|min:5|max:1440',
        ]);

        $keepOld = $request->boolean('keep_old_active');
        $graceMinutes = (int) $request->input('grace_period_minutes', 60);

        $this->rotationService->rotateCredential(
            $credential,
            $request->username,
            $request->password,
            $keepOld,
            $graceMinutes,
            auth('admin')->user()?->username ?? 'admin'
        );

        return redirect()->route('admin.credentials.index')
            ->with('success', "Credentials for '{$credential->display_label}' updated." . ($keepOld ? " Old login will remain active for {$graceMinutes} minutes." : ""));
    }

    public function toggle(VpnCredential $credential)
    {
        $credential->update([
            'is_active' => !$credential->is_active,
        ]);

        $status = $credential->is_active ? 'activated' : 'deactivated';
        return redirect()->route('admin.credentials.index')
            ->with('info', "Account '{$credential->display_label}' has been {$status}.");
    }
}
