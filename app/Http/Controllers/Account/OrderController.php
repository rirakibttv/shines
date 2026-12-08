<?php

namespace App\Http\Controllers\Account;

use App\Http\Controllers\Controller;
use Illuminate\View\View;

class OrderController extends Controller
{
    public function index(): View
    {
        $orders = auth()->user()
            ->orders()
            ->with('payment')
            ->withCount('items')
            ->latest()
            ->paginate(15);

        return view('account.orders.index', ['orders' => $orders]);
    }
}
