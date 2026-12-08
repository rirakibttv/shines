<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\StoreSetting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class StoreSettingController extends Controller
{
    private const KEYS = ['brand_name', 'tagline', 'announcement', 'contact_phone', 'contact_email', 'address', 'delivery_fee', 'bkash_number', 'low_stock_threshold'];

    public function edit(): View
    {
        $settings = collect(self::KEYS)->mapWithKeys(fn (string $key): array => [$key => StoreSetting::valueFor($key)])->all();

        return view('admin.settings.edit', ['settings' => $settings]);
    }

    public function update(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'brand_name' => ['required', 'string', 'max:100'],
            'tagline' => ['required', 'string', 'max:160'],
            'announcement' => ['required', 'string', 'max:200'],
            'contact_phone' => ['required', 'regex:/^01[3-9][0-9]{8}$/'],
            'contact_email' => ['nullable', 'email', 'max:255'],
            'address' => ['required', 'string', 'max:500'],
            'delivery_fee' => ['required', 'integer', 'min:0', 'max:5000'],
            'bkash_number' => ['required', 'regex:/^01[3-9][0-9]{8}$/'],
            'low_stock_threshold' => ['required', 'integer', 'min:0', 'max:100000'],
        ], [
            'contact_phone.regex' => 'একটি সঠিক বাংলাদেশি মোবাইল নম্বর দিন।',
            'bkash_number.regex' => 'একটি সঠিক bKash নম্বর দিন।',
        ]);

        DB::transaction(function () use ($validated): void {
            foreach ($validated as $key => $value) {
                StoreSetting::query()->updateOrCreate(['key' => $key], ['value' => (string) ($value ?? '')]);
            }
        });

        return back()->with('success', 'সাইটের সেটিংস সংরক্ষণ হয়েছে।');
    }
}
