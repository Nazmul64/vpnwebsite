<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\AppConfig;
use App\Models\AppConfigVersion;
use App\Services\RemoteConfigService;

class JsonConfigController extends Controller
{
    protected RemoteConfigService $configService;

    public function __construct(RemoteConfigService $configService)
    {
        $this->configService = $configService;
    }

    public function index()
    {
        $config = AppConfig::first() ?? AppConfig::create([
            'app_name' => 'XJ Tunnel VPN',
            'app_version' => '1.0.0',
            'min_version' => '1.0.0',
            'latest_version' => '1.0.0',
            'maintenance_mode' => false,
            'features_json' => [
                'server_selection' => true,
                'auto_reconnect' => true,
                'split_tunneling' => true,
                'configuration_refresh' => true,
                'custom_setup' => true,
            ],
            'version_number' => 1,
        ]);

        $versions = AppConfigVersion::latest('version_number')->take(15)->get();
        $compiledJson = json_encode($this->configService->getMobileConfig(), JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES);

        return view('admin.config.index', compact('config', 'versions', 'compiledJson'));
    }

    public function update(Request $request)
    {
        $validated = $request->validate([
            'app_name' => 'required|string|max:50',
            'app_version' => 'required|string|max:20',
            'min_version' => 'required|string|max:20',
            'latest_version' => 'required|string|max:20',
            'download_link' => 'nullable|url',
            'announcement' => 'nullable|string',
            'change_description' => 'nullable|string|max:255',
        ]);

        $features = [
            'server_selection' => $request->boolean('feature_server_selection'),
            'auto_reconnect' => $request->boolean('feature_auto_reconnect'),
            'split_tunneling' => $request->boolean('feature_split_tunneling'),
            'configuration_refresh' => $request->boolean('feature_configuration_refresh'),
            'custom_setup' => $request->boolean('feature_custom_setup'),
            'kill_switch' => $request->boolean('feature_kill_switch'),
        ];

        $data = [
            'app_name' => $validated['app_name'],
            'app_version' => $validated['app_version'],
            'min_version' => $validated['min_version'],
            'latest_version' => $validated['latest_version'],
            'download_link' => $validated['download_link'] ?? null,
            'force_update' => $request->boolean('force_update'),
            'maintenance_mode' => $request->boolean('maintenance_mode'),
            'announcement' => $validated['announcement'] ?? null,
            'features_json' => $features,
        ];

        $updated = $this->configService->publishConfigUpdate(
            $data,
            $request->input('change_description', 'Updated via admin panel'),
            auth('admin')->user()?->username ?? 'admin'
        );

        return redirect()->route('admin.config.index')
            ->with('success', "Remote configuration published: Version v{$updated->version_number}");
    }

    public function rollback(Request $request, int $versionId)
    {
        $success = $this->configService->rollbackVersion($versionId);

        if ($success) {
            return redirect()->route('admin.config.index')
                ->with('success', 'Configuration rolled back to selected version snapshot.');
        }

        return redirect()->route('admin.config.index')
            ->with('error', 'Failed to rollback configuration.');
    }

    public function download()
    {
        $payload = $this->configService->getMobileConfig();
        $json = json_encode($payload, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES);

        return response($json, 200, [
            'Content-Type' => 'application/json',
            'Content-Disposition' => 'attachment; filename="vpn_config_v' . ($payload['data']['config_version'] ?? 1) . '.json"',
        ]);
    }
}
