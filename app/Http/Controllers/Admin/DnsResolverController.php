<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\DnsResolver;

class DnsResolverController extends Controller
{
    public function index()
    {
        $resolvers = DnsResolver::orderBy('country_code', 'asc')->get();
        return view('admin.dns_resolvers.index', compact('resolvers'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'operator_name' => 'required|string|max:100',
            'country_code' => 'required|string|max:10',
            'resolver_ip' => 'required|string|max:64',
        ]);

        DnsResolver::create([
            'operator_name' => $request->input('operator_name'),
            'country_code' => strtoupper($request->input('country_code')),
            'resolver_ip' => $request->input('resolver_ip'),
            'is_working' => $request->boolean('is_working', true),
            'latency_ms' => (int) $request->input('latency_ms', 25),
        ]);

        return redirect()->route('admin.dns-resolvers.index')
            ->with('success', 'DNS resolver added successfully.');
    }

    public function toggle(DnsResolver $resolver)
    {
        $resolver->is_working = !$resolver->is_working;
        $resolver->save();

        return redirect()->route('admin.dns-resolvers.index')
            ->with('success', "Resolver {$resolver->resolver_ip} status updated.");
    }

    public function destroy(DnsResolver $resolver)
    {
        $resolver->delete();
        return redirect()->route('admin.dns-resolvers.index')
            ->with('success', 'Resolver removed.');
    }
}
