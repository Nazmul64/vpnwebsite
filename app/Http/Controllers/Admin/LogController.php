<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\SystemLog;
use App\Models\AdminLoginLog;
use App\Models\ServerInstallLog;
use App\Models\ApiLog;

class LogController extends Controller
{
    public function index(Request $request)
    {
        $tab = $request->query('tab', 'system');

        $systemLogs = SystemLog::latest()->take(100)->paginate(20, ['*'], 'sys_page');
        $loginLogs = AdminLoginLog::latest('login_at')->take(100)->paginate(20, ['*'], 'login_page');
        $installLogs = ServerInstallLog::with('server')->latest()->take(100)->paginate(20, ['*'], 'install_page');
        $apiLogs = ApiLog::latest('created_at')->take(100)->paginate(20, ['*'], 'api_page');

        return view('admin.logs.index', compact('systemLogs', 'loginLogs', 'installLogs', 'apiLogs', 'tab'));
    }

    public function clear(Request $request)
    {
        $type = $request->input('type', 'system');

        if ($type === 'system') {
            SystemLog::truncate();
        } elseif ($type === 'api') {
            ApiLog::truncate();
        } elseif ($type === 'install') {
            ServerInstallLog::truncate();
        }

        return redirect()->route('admin.logs.index')
            ->with('success', ucfirst($type) . ' logs cleared.');
    }
}
