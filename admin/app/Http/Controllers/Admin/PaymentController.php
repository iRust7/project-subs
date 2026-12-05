<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use Illuminate\View\View;

class PaymentController extends Controller
{
    public function index(): View
    {
        return view('admin.payments', ['payments' => Payment::query()
            ->join('users', 'users.id', '=', 'payments.user_id')
            ->select(['payments.order_id', 'payments.amount', 'payments.status', 'payments.created_at', 'payments.paid_at', 'users.email as owner_email'])
            ->orderByDesc('payments.id')->paginate(20)]);
    }
}
