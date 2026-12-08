<?php

namespace Tests\Feature\Admin;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Payment;
use App\Models\Post;
use App\Models\Product;
use App\Models\StoreSetting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StoreManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_dashboard_reads_store_counts_from_the_database(): void
    {
        $admin = User::factory()->admin()->create();
        Product::factory()->count(2)->create();
        Product::factory()->create(['is_active' => false]);
        Order::factory()->create(['status' => 'pending']);
        Post::factory()->published()->create();
        Post::factory()->create(['status' => 'draft']);

        $response = $this->actingAs($admin)->get(route('admin.dashboard'));

        $response->assertOk()
            ->assertViewHas('productCount', 3)
            ->assertViewHas('activeProductCount', 2)
            ->assertViewHas('pendingOrderCount', 1)
            ->assertViewHas('orderCount', 1)
            ->assertViewHas('publishedPostCount', 1)
            ->assertViewHas('draftPostCount', 1);
    }

    public function test_customer_cannot_open_admin_dashboard(): void
    {
        $customer = User::factory()->create();

        $this->actingAs($customer)->get(route('admin.dashboard'))->assertForbidden();
    }

    public function test_admin_can_create_a_product_and_initial_stock_record(): void
    {
        $admin = User::factory()->admin()->create();

        $response = $this->actingAs($admin)->post(route('admin.products.store'), [
            'name' => 'Amigo Test Wash',
            'slug' => 'amigo-test-wash',
            'sku' => 'AMG-TEST-001',
            'description' => 'Test product description.',
            'category' => 'car-wash',
            'size_label' => '500 ml',
            'price' => 400,
            'stock' => 12,
            'is_active' => '1',
        ]);

        $response->assertRedirectToRoute('admin.products.index');
        $this->assertDatabaseHas('products', ['sku' => 'AMG-TEST-001', 'stock' => 12]);
        $this->assertDatabaseHas('stock_movements', [
            'stock_before' => 0,
            'stock_after' => 12,
            'quantity_change' => 12,
            'reason' => 'নতুন পণ্যের প্রারম্ভিক স্টক',
        ]);
    }

    public function test_admin_stock_adjustment_is_saved_with_an_audit_record(): void
    {
        $admin = User::factory()->admin()->create();
        $product = Product::factory()->create(['stock' => 8]);

        $response = $this->actingAs($admin)->patch(route('admin.stock.update', $product), [
            'stock' => 5,
            'reason' => 'স্টক গণনা সংশোধন',
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('products', ['id' => $product->id, 'stock' => 5]);
        $this->assertDatabaseHas('stock_movements', [
            'product_id' => $product->id,
            'user_id' => $admin->id,
            'stock_before' => 8,
            'stock_after' => 5,
            'quantity_change' => -3,
            'reason' => 'স্টক গণনা সংশোধন',
        ]);
    }

    public function test_admin_can_publish_a_post_that_appears_on_the_public_blog(): void
    {
        $admin = User::factory()->admin()->create();

        $response = $this->actingAs($admin)->post(route('admin.posts.store'), [
            'title' => 'গাড়ি পরিষ্কারের যত্ন',
            'slug' => 'car-cleaning-care',
            'excerpt' => 'পরিষ্কারের কিছু পরামর্শ।',
            'body' => 'পোস্টের বিস্তারিত লেখা।',
            'status' => 'published',
        ]);

        $response->assertRedirectToRoute('admin.posts.index');
        $this->assertDatabaseHas('posts', [
            'slug' => 'car-cleaning-care',
            'status' => 'published',
            'author_id' => $admin->id,
        ]);
        $this->get(route('blog.show', 'car-cleaning-care'))->assertOk()->assertSee('পোস্টের বিস্তারিত লেখা।');
    }

    public function test_admin_can_update_settings_used_by_storefront_and_checkout(): void
    {
        $admin = User::factory()->admin()->create();

        $response = $this->actingAs($admin)->put(route('admin.settings.update'), [
            'brand_name' => 'Amigo Demo Shop',
            'tagline' => 'নতুন স্লোগান',
            'announcement' => 'আজ ফ্রি ডেলিভারি',
            'contact_phone' => '01736130130',
            'contact_email' => 'hello@example.com',
            'address' => 'রাজশাহী, বাংলাদেশ',
            'delivery_fee' => 125,
            'bkash_number' => '01812345678',
            'low_stock_threshold' => 7,
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('store_settings', ['key' => 'delivery_fee', 'value' => '125']);
        $this->get(route('home'))->assertOk()->assertSee('Amigo Demo Shop')->assertSee('আজ ফ্রি ডেলিভারি');
        $this->get(route('checkout.show'))->assertOk()->assertViewHas('deliveryFee', 125)->assertViewHas('bkashNumber', '01812345678');
    }

    public function test_checkout_saves_order_payment_and_stock_movement_to_the_database(): void
    {
        $product = Product::factory()->create(['price' => 400, 'stock' => 5]);
        StoreSetting::query()->create(['key' => 'delivery_fee', 'value' => '80']);

        $response = $this->post(route('checkout.store'), [
            'items' => json_encode([['id' => $product->id, 'quantity' => 2]], JSON_THROW_ON_ERROR),
            'customer_name' => 'Test Customer',
            'phone' => '01736130130',
            'district' => 'রাজশাহী',
            'address' => 'পরীক্ষার ঠিকানা',
            'payment_method' => 'cash_on_delivery',
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('orders', ['customer_name' => 'Test Customer', 'subtotal' => 800, 'delivery_fee' => 80, 'total' => 880]);
        $this->assertDatabaseHas('payments', ['method' => 'cash_on_delivery', 'status' => 'pending', 'amount' => 880]);
        $this->assertDatabaseHas('products', ['id' => $product->id, 'stock' => 3]);
        $this->assertDatabaseHas('stock_movements', ['product_id' => $product->id, 'stock_before' => 5, 'stock_after' => 3, 'quantity_change' => -2]);
    }

    public function test_admin_cancellation_restores_stock_and_updates_payment_status(): void
    {
        $admin = User::factory()->admin()->create();
        $product = Product::factory()->create(['stock' => 4]);
        $order = Order::factory()->create(['status' => 'pending']);
        OrderItem::factory()->for($order)->for($product)->create(['quantity' => 2]);
        Payment::factory()->for($order)->create();

        $response = $this->actingAs($admin)->patch(route('admin.orders.update', $order), [
            'status' => 'cancelled',
            'payment_status' => 'refunded',
            'admin_note' => 'ক্রেতার অনুরোধে বাতিল',
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('orders', ['id' => $order->id, 'status' => 'cancelled']);
        $this->assertDatabaseHas('payments', ['order_id' => $order->id, 'status' => 'refunded', 'admin_note' => 'ক্রেতার অনুরোধে বাতিল']);
        $this->assertDatabaseHas('products', ['id' => $product->id, 'stock' => 6]);
        $this->assertDatabaseHas('stock_movements', ['product_id' => $product->id, 'stock_before' => 4, 'stock_after' => 6, 'quantity_change' => 2]);
    }
}
