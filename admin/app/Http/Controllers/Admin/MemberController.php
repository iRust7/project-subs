<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\View\View;

class MemberController extends Controller
{
    public function index(): View
    {
        return view('admin.members', ['members' => User::query()
            ->select(['id', 'name', 'email', 'demo_access_expires_at'])
            ->withExists(['subscriptions as has_paid_access' => fn ($query) => $query
                ->where('starts_at', '<=', now())
                ->where('expires_at', '>', now())
                ->whereHas('payment', fn ($payment) => $payment->where('status', 'paid'))])
            ->orderByDesc('id')->paginate(20)]);
    }
}
