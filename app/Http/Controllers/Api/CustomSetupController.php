<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Services\CustomSetupService;
use App\Services\PayloadGeneratorService;
use App\Services\VpnCompatibilityService;
use App\Models\CustomVpnConfiguration;
use App\Models\Server;

class CustomSetupController extends Controller
{
    protected CustomSetupService $setupService;
    protected PayloadGeneratorService $generatorService;
    protected VpnCompatibilityService $compatibilityService;

    public function __construct(
        CustomSetupService $setupService,
        PayloadGeneratorService $generatorService,
        VpnCompatibilityService $compatibilityService
    ) {
        $this->setupService = $setupService;
        $this->generatorService = $generatorService;
        $this->compatibilityService = $compatibilityService;
    }

    /**
     * GET /api/custom-setup/options
     */
    public function getOptions(Request $request)
    {
        $serverId = $request->query('server_id') ? intval($request->query('server_id')) : null;
        $options = $this->setupService->getOptions($serverId);

        return response()->json($options);
    }

    /**
     * GET /api/custom-setup/configurations
     */
    public function listConfigurations(Request $request)
    {
        $hwid = $request->header('X-Device-HWID') ?: $request->query('hwid');
        $userId = auth()->id();

        $data = $this->setupService->listConfigurations($hwid, $userId);

        return response()->json($data);
    }

    /**
     * POST /api/custom-setup/configurations
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'protocol' => 'required|string|max:50',
            'payload_mode' => 'nullable|string|in:normal,split,direct',
            'payload' => 'nullable|string|max:4096',
            'server_dns_mode' => 'nullable|string|max:50',
            'url_host' => 'nullable|string|max:255',
            'request_method' => 'nullable|string|max:20',
            'injection_method' => 'nullable|string|max:50',
            'rotate_enabled' => 'nullable|boolean',
            'front_query_enabled' => 'nullable|boolean',
            'back_query_enabled' => 'nullable|boolean',
            'online_host_enabled' => 'nullable|boolean',
            'forward_host_enabled' => 'nullable|boolean',
            'reverse_proxy_enabled' => 'nullable|boolean',
            'keep_alive_enabled' => 'nullable|boolean',
            'user_agent_enabled' => 'nullable|boolean',
            'user_agent_value' => 'nullable|string|max:255',
            'referer_enabled' => 'nullable|boolean',
            'referer_value' => 'nullable|string|max:255',
            'raw_enabled' => 'nullable|boolean',
            'dual_connect_enabled' => 'nullable|boolean',
            'is_active' => 'nullable|boolean',
            'vpn_server_id' => 'nullable|integer',
            'proxy' => 'nullable|array',
            'proxy.proxy_type' => 'nullable|string|in:http,https,socks4,socks5',
            'proxy.proxy_host' => 'nullable|string|max:255',
            'proxy.proxy_port' => 'nullable|integer|between:1,65535',
            'proxy.username' => 'nullable|string|max:100',
            'proxy.password' => 'nullable|string|max:100',
        ]);

        $hwid = $request->header('X-Device-HWID') ?: $request->input('hwid');
        $userId = auth()->id();

        $config = $this->setupService->saveConfiguration($validated, $hwid, $userId);

        return response()->json([
            'success' => true,
            'message' => "Configuration '{$config->name}' saved successfully.",
            'data' => $config->load('proxy'),
        ], 201);
    }

    /**
     * GET /api/custom-setup/configurations/{id}
     */
    public function show($id)
    {
        $config = CustomVpnConfiguration::with(['proxy', 'server'])->findOrFail($id);

        return response()->json([
            'success' => true,
            'data' => $config,
        ]);
    }

    /**
     * PUT /api/custom-setup/configurations/{id}
     */
    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'protocol' => 'required|string|max:50',
            'payload_mode' => 'nullable|string|in:normal,split,direct',
            'payload' => 'nullable|string|max:4096',
            'server_dns_mode' => 'nullable|string|max:50',
            'url_host' => 'nullable|string|max:255',
            'request_method' => 'nullable|string|max:20',
            'injection_method' => 'nullable|string|max:50',
            'rotate_enabled' => 'nullable|boolean',
            'front_query_enabled' => 'nullable|boolean',
            'back_query_enabled' => 'nullable|boolean',
            'online_host_enabled' => 'nullable|boolean',
            'forward_host_enabled' => 'nullable|boolean',
            'reverse_proxy_enabled' => 'nullable|boolean',
            'keep_alive_enabled' => 'nullable|boolean',
            'user_agent_enabled' => 'nullable|boolean',
            'referer_enabled' => 'nullable|boolean',
            'raw_enabled' => 'nullable|boolean',
            'dual_connect_enabled' => 'nullable|boolean',
            'is_active' => 'nullable|boolean',
            'proxy' => 'nullable|array',
        ]);

        $hwid = $request->header('X-Device-HWID') ?: $request->input('hwid');
        $userId = auth()->id();

        $config = $this->setupService->saveConfiguration($validated, $hwid, $userId, intval($id));

        return response()->json([
            'success' => true,
            'message' => "Configuration '{$config->name}' updated successfully.",
            'data' => $config->load('proxy'),
        ]);
    }

    /**
     * DELETE /api/custom-setup/configurations/{id}
     */
    public function destroy($id)
    {
        $config = CustomVpnConfiguration::findOrFail($id);
        $name = $config->name;
        $config->delete();

        return response()->json([
            'success' => true,
            'message' => "Configuration '{$name}' deleted successfully.",
        ]);
    }

    /**
     * POST /api/custom-setup/configurations/{id}/activate
     */
    public function activate(Request $request, $id)
    {
        $hwid = $request->header('X-Device-HWID') ?: $request->input('hwid');
        $userId = auth()->id();

        $config = $this->setupService->activateConfiguration(intval($id), $hwid, $userId);

        return response()->json([
            'success' => true,
            'message' => "Configuration '{$config->name}' is now active.",
            'data' => $config,
        ]);
    }

    /**
     * POST /api/custom-setup/configurations/{id}/duplicate
     */
    public function duplicate(Request $request, $id)
    {
        $hwid = $request->header('X-Device-HWID') ?: $request->input('hwid');
        $userId = auth()->id();

        $replica = $this->setupService->duplicateConfiguration(intval($id), $hwid, $userId);

        return response()->json([
            'success' => true,
            'message' => "Configuration duplicated as '{$replica->name}'.",
            'data' => $replica,
        ], 201);
    }

    /**
     * POST /api/custom-setup/generate-payload
     */
    public function generatePayload(Request $request)
    {
        $validated = $request->validate([
            'payload_mode' => 'nullable|string',
            'request_method' => 'nullable|string',
            'injection_method' => 'nullable|string',
            'url_host' => 'nullable|string|max:255',
            'query_method' => 'nullable|string',
            'rotate_enabled' => 'nullable|boolean',
            'front_query_enabled' => 'nullable|boolean',
            'back_query_enabled' => 'nullable|boolean',
            'online_host_enabled' => 'nullable|boolean',
            'forward_host_enabled' => 'nullable|boolean',
            'reverse_proxy_enabled' => 'nullable|boolean',
            'keep_alive_enabled' => 'nullable|boolean',
            'user_agent_enabled' => 'nullable|boolean',
            'user_agent_value' => 'nullable|string',
            'referer_enabled' => 'nullable|boolean',
            'referer_value' => 'nullable|string',
            'raw_enabled' => 'nullable|boolean',
            'dual_connect_enabled' => 'nullable|boolean',
        ]);

        $result = $this->generatorService->generate($validated);

        return response()->json($result);
    }

    /**
     * POST /api/custom-setup/validate-payload
     */
    public function validatePayload(Request $request)
    {
        $request->validate([
            'payload' => 'required|string',
        ]);

        $result = $this->generatorService->validatePayload($request->input('payload'));

        return response()->json($result);
    }

    /**
     * POST /api/custom-setup/test-connection
     */
    public function testConnection(Request $request)
    {
        $request->validate([
            'url_host' => 'required|string|max:255',
            'port' => 'nullable|integer|between:1,65535',
            'protocol' => 'nullable|string',
        ]);

        $res = $this->setupService->testConnection($request->all());

        return response()->json($res);
    }

    /**
     * POST /api/custom-setup/share
     */
    public function share(Request $request)
    {
        $request->validate([
            'configuration_id' => 'required|integer',
        ]);

        $hwid = $request->header('X-Device-HWID') ?: $request->input('hwid');
        $userId = auth()->id();

        $res = $this->setupService->shareConfiguration(intval($request->configuration_id), $hwid, $userId);

        return response()->json($res);
    }

    /**
     * POST /api/custom-setup/import
     */
    public function import(Request $request)
    {
        $request->validate([
            'share_string' => 'required|string',
        ]);

        $hwid = $request->header('X-Device-HWID') ?: $request->input('hwid');
        $userId = auth()->id();

        $res = $this->setupService->importConfiguration($request->input('share_string'), $hwid, $userId);

        return response()->json($res);
    }

    /**
     * POST /api/custom-setup/connect
     */
    public function connect(Request $request)
    {
        $request->validate([
            'configuration_id' => 'required|integer',
        ]);

        $hwid = $request->header('X-Device-HWID') ?: $request->input('hwid');
        $userId = auth()->id();

        $profile = $this->setupService->buildConnectionProfile(intval($request->configuration_id), $hwid, $userId);

        return response()->json($profile);
    }

    /**
     * POST /api/custom-setup/disconnect
     */
    public function disconnect(Request $request)
    {
        return response()->json([
            'success' => true,
            'message' => 'Custom VPN profile session terminated.',
        ]);
    }
}
