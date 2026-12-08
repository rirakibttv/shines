<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\View\View;

class OrderController extends Controller
{
    public function show(Request $request, Order $order): View
    {
        $token = $request->query('token');
        $isOwner = $request->user()?->id === $order->user_id;
        $isAdmin = $request->user()?->is_admin === true;
        $hasValidToken = is_string($token)
            && $token !== ''
            && hash_equals($order->view_token_hash, hash('sha256', $token));

        abort_unless($isOwner || $isAdmin || $hasValidToken, 404);

        $order->load(['items', 'payment']);

        return view('orders.show', ['order' => $order]);
    }
}
