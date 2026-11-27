<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Admin;
use App\Models\AdminLoginLog;
use App\Models\SystemLog;

class AuthController extends Controller
{
    public function showLogin()
    {
        if (Auth::guard('admin')->check()) {
            return redirect()->route('admin.dashboard');
        }
        return view('admin.auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'login' => 'required|string',
            'password' => 'required|string',
        ]);

        $loginType = filter_var($credentials['login'], FILTER_VALIDATE_EMAIL) ? 'email' : 'username';

        $attemptCredentials = [
            $loginType => $credentials['login'],
            'password' => $credentials['password'],
            'is_active' => true,
        ];

        $remember = $request->boolean('remember');

        if (Auth::guard('admin')->attempt($attemptCredentials, $remember)) {
            $request->session()->regenerate();
            $admin = Auth::guard('admin')->user();

            // Log successful login
            $log = AdminLoginLog::create([
                'admin_id' => $admin->id,
                'username' => $admin->username,
                'ip_address' => $request->ip(),
                'browser' => $this->parseBrowser($request->userAgent()),
                'os' => $this->parseOs($request->userAgent()),
                'status' => 'success',
                'login_at' => now(),
            ]);

            session(['login_log_id' => $log->id]);

            SystemLog::log('admin', "Admin '{$admin->username}' logged in successfully from IP {$request->ip()}", 'info');

            return redirect()->intended(route('admin.dashboard'))
                ->with('success', "Welcome back, {$admin->name}!");
        }

        // Log failed attempt
        AdminLoginLog::create([
            'admin_id' => null,
            'username' => $credentials['login'],
            'ip_address' => $request->ip(),
            'browser' => $this->parseBrowser($request->userAgent()),
            'os' => $this->parseOs($request->userAgent()),
            'status' => 'failed',
            'login_at' => now(),
        ]);

        SystemLog::log('admin', "Failed login attempt for user '{$credentials['login']}' from IP {$request->ip()}", 'warning');

        return back()->withErrors([
            'login' => 'Invalid credentials or inactive account.',
        ])->onlyInput('login');
    }

    public function logout(Request $request)
    {
        if ($logId = session('login_log_id')) {
            AdminLoginLog::where('id', $logId)->update(['logout_at' => now()]);
        }

        Auth::guard('admin')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->with('info', 'You have been logged out securely.');
    }

    private function parseBrowser(?string $ua): string
    {
        if (!$ua) return 'Unknown';
        if (str_contains($ua, 'Edg/')) return 'Microsoft Edge';
        if (str_contains($ua, 'Chrome/')) return 'Google Chrome';
        if (str_contains($ua, 'Firefox/')) return 'Mozilla Firefox';
        if (str_contains($ua, 'Safari/') && !str_contains($ua, 'Chrome/')) return 'Apple Safari';
        return 'Standard Browser';
    }

    private function parseOs(?string $ua): string
    {
        if (!$ua) return 'Unknown';
        if (str_contains($ua, 'Windows NT 10.0')) return 'Windows 10/11';
        if (str_contains($ua, 'Mac OS X')) return 'macOS';
        if (str_contains($ua, 'Linux')) return 'Linux';
        if (str_contains($ua, 'Android')) return 'Android';
        if (str_contains($ua, 'iPhone') || str_contains($ua, 'iPad')) return 'iOS';
        return 'Unknown OS';
    }
}
