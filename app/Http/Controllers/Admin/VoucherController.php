<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Voucher;
use App\Models\SystemLog;

class VoucherController extends Controller
{
    public function index()
    {
        $vouchers = Voucher::latest()->paginate(20);
        $totalActive = Voucher::where('status', 'active')->count();
        $totalUsed = Voucher::where('status', 'exhausted')->orWhere('used_count', '>', 0)->count();

        return view('admin.vouchers.index', compact('vouchers', 'totalActive', 'totalUsed'));
    }

    public function generate(Request $request)
    {
        $request->validate([
            'count' => 'required|numeric|min:1|max:500',
            'duration_minutes' => 'required|numeric|min:10',
            'max_uses' => 'required|numeric|min:1',
            'prefix' => 'nullable|string|max:10',
            'note' => 'nullable|string|max:100',
            'expires_days' => 'nullable|numeric|min:1|max:365',
        ]);

        $count = (int) $request->input('count');
        $duration = (int) $request->input('duration_minutes');
        $maxUses = (int) $request->input('max_uses');
        $prefix = strtoupper(trim($request->input('prefix', 'XJ')));
        $note = $request->input('note', 'Generated via admin panel');
        $expiresAt = $request->input('expires_days') ? now()->addDays((int) $request->input('expires_days')) : null;

        for ($i = 0; $i < $count; $i++) {
            Voucher::create([
                'code' => Voucher::generateCode($prefix),
                'duration_minutes' => $duration,
                'max_uses' => $maxUses,
                'used_count' => 0,
                'expires_at' => $expiresAt,
                'status' => 'active',
                'note' => $note,
            ]);
        }

        SystemLog::log('admin', "Generated {$count} vouchers with duration {$duration}m (prefix: {$prefix})", 'info');

        return redirect()->route('admin.vouchers.index')
            ->with('success', "{$count} vouchers generated successfully!");
    }

    public function revoke(Voucher $voucher)
    {
        $voucher->status = 'revoked';
        $voucher->save();

        SystemLog::log('admin', "Voucher {$voucher->code} revoked", 'warning');

        return redirect()->route('admin.vouchers.index')
            ->with('success', "Voucher {$voucher->code} has been revoked.");
    }

    public function destroy(Voucher $voucher)
    {
        $voucher->delete();
        return redirect()->route('admin.vouchers.index')
            ->with('success', 'Voucher deleted successfully.');
    }
}
