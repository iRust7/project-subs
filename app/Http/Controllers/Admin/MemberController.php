<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class MemberController extends Controller
{
    public function index(): View
    {
        return view('admin.members', ['members' => User::query()
            ->select(['id', 'name', 'email', 'is_admin', 'banned_at', 'demo_access_expires_at'])
            ->withExists(['subscriptions as has_paid_access' => fn ($query) => $query
                ->where('starts_at', '<=', now())
                ->where('expires_at', '>', now())
                ->whereHas('payment', fn ($payment) => $payment->where('status', 'paid'))])
            ->orderByDesc('id')->paginate(20)]);
    }

    public function ban(User $member): RedirectResponse
    {
        abort_if($member->is_admin, 403);
        DB::transaction(function () use ($member): void {
            $member->banned_at = now();
            $member->setRememberToken(null);
            $member->save();
            DB::table('sessions')->where('user_id', $member->id)->delete();
        });

        return back()->with('status', 'Pembaca diblokir.');
    }

    public function unban(User $member): RedirectResponse
    {
        abort_if($member->is_admin, 403);
        $member->banned_at = null;
        $member->save();

        return back()->with('status', 'Blokir pembaca dicabut.');
    }

    public function destroy(User $member): RedirectResponse
    {
        abort_if($member->is_admin, 403);
        DB::transaction(function () use ($member): void {
            $member->delete();
            DB::table('sessions')->where('user_id', $member->id)->delete();
        });

        return back()->with('status', 'Akun pembaca dihapus dari daftar. Riwayat transaksi tetap tersimpan.');
    }
}
