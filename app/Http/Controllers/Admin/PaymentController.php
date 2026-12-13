<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PaymentController extends Controller
{
    public function index(Request $request): View
    {
        $statuses = ['pending' => 'Menunggu', 'paid' => 'Dibayar', 'refunded' => 'Dikembalikan', 'expired' => 'Kedaluwarsa', 'failed' => 'Gagal'];
        $status = $request->query('status');
        abort_unless($status === null || (is_string($status) && isset($statuses[$status])), 404);

        return view('admin.payments', ['payments' => Payment::query()
            ->join('users', 'users.id', '=', 'payments.user_id')
            ->select(['payments.id', 'payments.order_id', 'payments.amount', 'payments.status', 'payments.created_at', 'payments.paid_at', 'users.email as owner_email'])
            ->when($status, fn ($query) => $query->where('payments.status', $status))
            ->orderByDesc('payments.id')->paginate(20)->withQueryString(), 'statuses' => $statuses, 'selectedStatus' => $status]);
    }
}
