<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SubscriptionController extends Controller
{
    public function show(): View
    {
        return view('landing.subscribe');
    }

    public function activate(Request $request): RedirectResponse
    {
        if ($request->except('_token') !== []) {
            return redirect()->route('subscribe.show')->withErrors(['activation' => 'Aktivasi TEST tidak menerima data paket atau pembayaran.']);
        }

        $now = now();
        $activated = $request->user()->newQuery()->whereKey($request->user()->getKey())
            ->whereNull('demo_access_activated_at')
            ->update(['demo_access_activated_at' => $now, 'demo_access_expires_at' => $now->copy()->addDays(30)]);

        $request->user()->refresh();

        return redirect()->route('subscribe.show')->with(
            'status',
            $activated ? 'Akses uji coba diaktifkan — tidak ada pembayaran atau transaksi.' : 'Akses uji coba sudah pernah diaktifkan; tidak dapat diulang atau diperpanjang.'
        );
    }
}
