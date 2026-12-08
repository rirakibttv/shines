<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\StockMovement;
use App\Models\StoreSetting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class StockController extends Controller
{
    public function index(): View
    {
        return view('admin.stock.index', [
            'products' => Product::query()->orderBy('stock')->orderBy('name')->paginate(25),
            'movements' => StockMovement::query()->with(['product', 'user'])->latest()->paginate(10, ['*'], 'movements_page'),
            'lowStockThreshold' => (int) StoreSetting::valueFor('low_stock_threshold'),
        ]);
    }

    public function update(Request $request, Product $product): RedirectResponse
    {
        $validated = $request->validate([
            'stock' => ['required', 'integer', 'min:0', 'max:1000000'],
            'reason' => ['required', 'string', 'max:200'],
        ]);

        DB::transaction(function () use ($product, $validated, $request): void {
            $lockedProduct = Product::query()->whereKey($product->id)->lockForUpdate()->firstOrFail();
            $oldStock = $lockedProduct->stock;
            $newStock = (int) $validated['stock'];
            $change = $newStock - $oldStock;

            if ($change === 0) {
                return;
            }

            $lockedProduct->update(['stock' => $newStock]);
            StockMovement::query()->create([
                'product_id' => $lockedProduct->id,
                'user_id' => $request->user()->id,
                'stock_before' => $oldStock,
                'stock_after' => $newStock,
                'quantity_change' => $change,
                'reason' => $validated['reason'],
            ]);
        });

        return back()->with('success', 'স্টক ও স্টক হিসাব আপডেট হয়েছে।');
    }
}
