<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use App\Models\Country;
use App\Models\Operator;
use App\Models\ConfigurationProvider;
use App\Services\RemoteConfigurationProviderService;

class GlobalNetworkApiController extends Controller
{
    protected RemoteConfigurationProviderService $providerService;

    public function __construct(RemoteConfigurationProviderService $providerService)
    {
        $this->providerService = $providerService;
    }

    /**
     * GET /api/v1/network/detect
     * Automatically identifies Country and Operator from mobile network info
     */
    public function detectNetwork(Request $request): JsonResponse
    {
        $countryIso = $request->input('country_iso') ?: $request->input('country');
        $operatorName = $request->input('operator_name') ?: $request->input('operator');
        $mcc = $request->input('mcc');
        $mnc = $request->input('mnc');

        $detection = $this->providerService->detectNetwork($countryIso, $operatorName, $mcc, $mnc);
        $localConfigs = $this->providerService->getLocalNetworks($detection['country_code'], $detection['operator_name']);

        return response()->json([
            'success' => true,
            'detection' => $detection,
            'local_networks_count' => count($localConfigs),
            'local_networks' => $localConfigs,
        ]);
    }

    /**
     * GET /api/v1/countries
     * Returns list of all supported countries with flags
     */
    public function getCountries(): JsonResponse
    {
        $countries = Country::where('is_active', true)
            ->withCount('operators')
            ->orderBy('country_name', 'asc')
            ->get();

        return response()->json([
            'success' => true,
            'total' => $countries->count(),
            'countries' => $countries,
        ]);
    }

    /**
     * GET /api/v1/operators
     * Returns operators for a given country or all operators
     */
    public function getOperators(Request $request): JsonResponse
    {
        $query = Operator::where('is_active', true);
        if ($request->filled('country_code')) {
            $query->where('country_code', strtoupper($request->input('country_code')));
        }

        $operators = $query->orderBy('operator_name', 'asc')->get();

        return response()->json([
            'success' => true,
            'total' => $operators->count(),
            'operators' => $operators,
        ]);
    }

    /**
     * GET /api/v1/networks/local
     * Returns matching VPN configurations for the user's detected operator & country
     */
    public function getLocalNetworks(Request $request): JsonResponse
    {
        $country = strtoupper($request->input('country', 'BD'));
        $operator = $request->input('operator');

        $configs = $this->providerService->getLocalNetworks($country, $operator);

        return response()->json([
            'success' => true,
            'country_code' => $country,
            'operator' => $operator,
            'total' => count($configs),
            'networks' => $configs,
        ]);
    }

    /**
     * GET /api/v1/networks/all
     * Returns all available configurations for that country + universal
     */
    public function getAllNetworks(Request $request): JsonResponse
    {
        $country = $request->filled('country') ? strtoupper($request->input('country')) : null;
        $configs = $this->providerService->getAllNetworks($country);

        return response()->json([
            'success' => true,
            'country_code' => $country,
            'total' => count($configs),
            'networks' => $configs,
        ]);
    }

    /**
     * GET /api/v1/providers/status
     */
    public function getProvidersStatus(): JsonResponse
    {
        $providers = ConfigurationProvider::with('syncLogs')->get();
        return response()->json([
            'success' => true,
            'providers' => $providers,
        ]);
    }

    /**
     * POST /api/v1/providers/sync
     */
    public function syncProviders(Request $request): JsonResponse
    {
        $providerId = $request->input('provider_id');
        $result = $this->providerService->syncFromRemoteProvider($providerId);
        return response()->json($result);
    }
}
