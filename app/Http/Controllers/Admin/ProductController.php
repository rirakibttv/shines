<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\StockMovement;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ProductController extends Controller
{
    public function index(Request $request): View
    {
        $products = Product::query()
            ->when($request->filled('search'), function ($query) use ($request): void {
                $search = $request->string('search')->trim()->toString();
                $query->where(function ($query) use ($search): void {
                    $query->where('name', 'like', "%{$search}%")
                        ->orWhere('sku', 'like', "%{$search}%");
                });
            })
            ->orderBy('name')
            ->paginate(20)
            ->withQueryString();

        return view('admin.products.index', ['products' => $products]);
    }

    public function create(): View
    {
        return view('admin.products.form', ['product' => new Product]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate($this->rules());
        $validated['is_active'] = $request->boolean('is_active');
        $validated['is_featured'] = $request->boolean('is_featured');

        DB::transaction(function () use ($validated, $request): void {
            $product = Product::query()->create($validated);

            if ($product->stock > 0) {
                StockMovement::query()->create([
                    'product_id' => $product->id,
                    'user_id' => $request->user()->id,
                    'stock_before' => 0,
                    'stock_after' => $product->stock,
                    'quantity_change' => $product->stock,
                    'reason' => 'নতুন পণ্যের প্রারম্ভিক স্টক',
                ]);
            }
        });

        return redirect()->route('admin.products.index')->with('success', 'পণ্যটি যোগ করা হয়েছে।');
    }

    public function edit(Product $product): View
    {
        return view('admin.products.form', ['product' => $product]);
    }

    public function update(Request $request, Product $product): RedirectResponse
    {
        $validated = $request->validate($this->rules($product));
        $validated['is_active'] = $request->boolean('is_active');
        $validated['is_featured'] = $request->boolean('is_featured');

        $product->update($validated);

        return redirect()->route('admin.products.index')->with('success', 'পণ্যের তথ্য আপডেট হয়েছে।');
    }

    public function destroy(Product $product): RedirectResponse
    {
        if ($product->orderItems()->exists()) {
            return back()->with('error', 'পুরোনো অর্ডারে থাকা পণ্য মুছবেন না। বিক্রি বন্ধ করতে পণ্যটি নিষ্ক্রিয় করুন।');
        }

        $product->delete();

        return redirect()->route('admin.products.index')->with('success', 'পণ্যটি মুছে ফেলা হয়েছে।');
    }

    /**
     * @return array<string, array<int, mixed>>
     */
    private function rules(?Product $product = null): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'slug' => ['required', 'string', 'max:255', Rule::unique('products', 'slug')->ignore($product)],
            'sku' => ['required', 'string', 'max:100', Rule::unique('products', 'sku')->ignore($product)],
            'description' => ['nullable', 'string', 'max:5000'],
            'category' => ['required', 'in:car-wash,polish,tyre,bike'],
            'size_label' => ['nullable', 'string', 'max:80'],
            'price' => ['required', 'integer', 'min:0', 'max:1000000'],
            'compare_at_price' => ['nullable', 'integer', 'gt:price', 'max:1000000'],
            'image_url' => ['nullable', 'url', 'starts_with:https://,http://', 'max:2048'],
            'stock' => $product ? ['prohibited'] : ['required', 'integer', 'min:0', 'max:1000000'],
            'badge' => ['nullable', 'string', 'max:80'],
        ];
    }
}
