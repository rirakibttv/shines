<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use App\Models\StockMovement;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class OrderController extends Controller
{
    public function index(Request $request): View
    {
        $orders = Order::query()
            ->with(['payment', 'user'])
            ->when($request->filled('status'), fn ($query) => $query->where('status', $request->string('status')->toString()))
            ->latest()
            ->paginate(20)
            ->withQueryString();

        return view('admin.orders.index', [
            'orders' => $orders,
            'statuses' => Order::STATUSES,
        ]);
    }

    public function show(Order $order): View
    {
        $order->load(['items', 'payment', 'user']);

        return view('admin.orders.show', [
            'order' => $order,
            'statuses' => Order::STATUSES,
            'paymentStatuses' => ['pending', 'paid', 'failed', 'refunded'],
        ]);
    }

    public function update(Request $request, Order $order): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', Rule::in(Order::STATUSES)],
            'payment_status' => ['required', Rule::in(['pending', 'paid', 'failed', 'refunded'])],
            'admin_note' => ['nullable', 'string', 'max:2000'],
        ]);

        DB::transaction(function () use ($order, $validated, $request): void {
            $lockedOrder = Order::query()->whereKey($order->id)->lockForUpdate()->firstOrFail();

            if ($lockedOrder->status === 'cancelled' && $validated['status'] !== 'cancelled') {
                throw ValidationException::withMessages([
                    'status' => 'বাতিল করা অর্ডার আবার চালু করা যাবে না। নতুন অর্ডার তৈরি করুন।',
                ]);
            }

            if ($validated['status'] === 'cancelled' && $lockedOrder->status !== 'cancelled') {
                $lockedOrder->loadMissing('items.product');

                foreach ($lockedOrder->items as $item) {
                    if (! $item->product) {
                        continue;
                    }

                    $product = Product::query()->whereKey($item->product_id)->lockForUpdate()->first();

                    if (! $product) {
                        continue;
                    }

                    $stockBefore = $product->stock;
                    $stockAfter = $stockBefore + $item->quantity;
                    $product->update(['stock' => $stockAfter]);
                    StockMovement::query()->create([
                        'product_id' => $product->id,
                        'user_id' => $request->user()->id,
                        'stock_before' => $stockBefore,
                        'stock_after' => $stockAfter,
                        'quantity_change' => $item->quantity,
                        'reason' => "বাতিল অর্ডার {$lockedOrder->order_number}",
                    ]);
                }
            }

            $lockedOrder->update(['status' => $validated['status']]);
            $lockedOrder->payment?->update([
                'status' => $validated['payment_status'],
                'verified_by' => $validated['payment_status'] === 'paid' ? $request->user()->id : null,
                'paid_at' => $validated['payment_status'] === 'paid' ? now() : null,
                'admin_note' => $validated['admin_note'] ?? null,
            ]);
        });

        return back()->with('success', 'অর্ডারের অবস্থা আপডেট হয়েছে।');
    }
}
