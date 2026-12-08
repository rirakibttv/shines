<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Payment;
use App\Models\Product;
use App\Models\StockMovement;
use App\Models\StoreSetting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class CheckoutController extends Controller
{
    public function show(): View
    {
        $products = Product::query()
            ->active()
            ->select(['id', 'name', 'price', 'stock'])
            ->orderBy('name')
            ->get();

        return view('checkout.show', [
            'products' => $products,
            'deliveryFee' => (int) StoreSetting::valueFor('delivery_fee'),
            'bkashNumber' => StoreSetting::valueFor('bkash_number'),
            'checkoutCatalog' => $products->map(fn (Product $product): array => [
                'id' => $product->id,
                'name' => $product->name,
                'price' => $product->price,
                'stock' => $product->stock,
            ])->values(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'items' => ['required', 'json', 'max:20000'],
            'customer_name' => ['required', 'string', 'max:255'],
            'phone' => ['required', 'regex:/^01[3-9][0-9]{8}$/'],
            'email' => ['nullable', 'email', 'max:255'],
            'district' => ['required', 'string', 'max:100'],
            'address' => ['required', 'string', 'max:3000'],
            'delivery_note' => ['nullable', 'string', 'max:1000'],
            'payment_method' => ['required', 'in:cash_on_delivery,bkash_manual'],
            'sender_phone' => ['nullable', 'required_if:payment_method,bkash_manual', 'regex:/^01[3-9][0-9]{8}$/'],
            'transaction_id' => ['nullable', 'required_if:payment_method,bkash_manual', 'string', 'max:100', 'unique:payments,transaction_id'],
        ], [
            'phone.regex' => 'একটি সঠিক বাংলাদেশি মোবাইল নম্বর দিন।',
            'sender_phone.regex' => 'bKash নম্বরটি সঠিকভাবে লিখুন।',
        ]);

        $decodedItems = json_decode($validated['items'], true, flags: JSON_THROW_ON_ERROR);
        $cartItems = Validator::make(['items' => $decodedItems], [
            'items' => ['required', 'array', 'min:1', 'max:30'],
            'items.*.id' => ['required', 'integer', 'min:1'],
            'items.*.quantity' => ['required', 'integer', 'min:1', 'max:20'],
        ])->validate()['items'];

        $quantities = collect($cartItems)
            ->groupBy(fn (array $item): int => (int) $item['id'])
            ->map(fn ($items): int => array_sum(array_column($items->all(), 'quantity')));

        $orderToken = Str::random(64);
        $deliveryFee = (int) StoreSetting::valueFor('delivery_fee');

        $order = DB::transaction(function () use ($validated, $quantities, $orderToken, $deliveryFee): Order {
            $products = Product::query()
                ->whereIn('id', $quantities->keys())
                ->where('is_active', true)
                ->orderBy('id')
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            if ($products->count() !== $quantities->count()) {
                throw ValidationException::withMessages([
                    'items' => 'কার্টে থাকা একটি পণ্য আর পাওয়া যাচ্ছে না। কার্ট আপডেট করে আবার চেষ্টা করুন।',
                ]);
            }

            $subtotal = 0;

            foreach ($quantities as $productId => $quantity) {
                $product = $products->get($productId);

                if (! $product instanceof Product || $product->stock < $quantity) {
                    throw ValidationException::withMessages([
                        'items' => 'একটি পণ্যের মজুত পর্যাপ্ত নেই। পরিমাণ কমিয়ে আবার চেষ্টা করুন।',
                    ]);
                }

                $subtotal += $product->price * $quantity;
            }

            $order = Order::query()->create([
                'order_number' => 'AS-'.now()->format('ymd').'-'.Str::upper(Str::random(8)),
                'view_token_hash' => hash('sha256', $orderToken),
                'user_id' => $userId = auth()->id(),
                'customer_name' => $validated['customer_name'],
                'phone' => $validated['phone'],
                'email' => $validated['email'] ?? null,
                'district' => $validated['district'],
                'address' => $validated['address'],
                'delivery_note' => $validated['delivery_note'] ?? null,
                'subtotal' => $subtotal,
                'delivery_fee' => $deliveryFee,
                'total' => $subtotal + $deliveryFee,
                'status' => 'pending',
            ]);

            foreach ($quantities as $productId => $quantity) {
                $product = $products->get($productId);
                $stockBefore = $product->stock;
                $product->decrement('stock', $quantity);

                StockMovement::query()->create([
                    'product_id' => $product->id,
                    'user_id' => $order->user_id,
                    'stock_before' => $stockBefore,
                    'stock_after' => $stockBefore - $quantity,
                    'quantity_change' => -$quantity,
                    'reason' => "অর্ডার {$order->order_number}",
                ]);

                OrderItem::query()->create([
                    'order_id' => $order->id,
                    'product_id' => $product->id,
                    'sku' => $product->sku,
                    'product_name' => $product->name,
                    'unit_price' => $product->price,
                    'quantity' => $quantity,
                    'line_total' => $product->price * $quantity,
                ]);
            }

            Payment::query()->create([
                'order_id' => $order->id,
                'method' => $validated['payment_method'],
                'status' => 'pending',
                'amount' => $order->total,
                'sender_phone' => $validated['sender_phone'] ?? null,
                'transaction_id' => $validated['transaction_id'] ?? null,
            ]);

            return $order;
        });

        return redirect()->route('orders.show', [
            'order' => $order->order_number,
            'token' => $orderToken,
        ]);
    }
}
