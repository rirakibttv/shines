<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\StoreSetting;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function __invoke(): View
    {
        $products = Product::query()
            ->active()
            ->orderByDesc('is_featured')
            ->orderBy('name')
            ->get();

        return view('welcome', [
            'products' => $products,
            'featuredProduct' => $products->firstWhere('is_featured', true),
            'storeSettings' => collect(['brand_name', 'tagline', 'announcement', 'contact_phone', 'contact_email', 'address'])
                ->mapWithKeys(fn (string $key): array => [$key => StoreSetting::valueFor($key)])
                ->all(),
        ]);
    }
}
