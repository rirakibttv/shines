<?php

namespace Tests\Feature\Http\Controllers;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_customer_login_accepts_customer_accounts(): void
    {
        $customer = User::factory()->create([
            'email' => 'customer@example.com',
        ]);

        $response = $this->post(route('login.store'), [
            'email' => $customer->email,
            'password' => 'password',
        ]);

        $response->assertRedirectToRoute('account.orders.index');
        $this->assertAuthenticatedAs($customer);
    }

    public function test_customer_login_rejects_admin_accounts(): void
    {
        $admin = User::factory()->admin()->create([
            'email' => 'admin@example.com',
        ]);

        $response = $this->post(route('login.store'), [
            'email' => $admin->email,
            'password' => 'password',
        ]);

        $response->assertSessionHasErrors(['email' => 'ইমেইল বা পাসওয়ার্ড সঠিক নয়।']);
        $this->assertGuest();
    }

    public function test_admin_login_accepts_admin_accounts(): void
    {
        $admin = User::factory()->admin()->create([
            'email' => 'admin@example.com',
        ]);

        $response = $this->post(route('admin.login.store'), [
            'email' => $admin->email,
            'password' => 'password',
        ]);

        $response->assertRedirectToRoute('admin.dashboard');
        $this->assertAuthenticatedAs($admin);
    }

    public function test_admin_login_rejects_customer_accounts(): void
    {
        $customer = User::factory()->create([
            'email' => 'customer@example.com',
        ]);

        $response = $this->post(route('admin.login.store'), [
            'email' => $customer->email,
            'password' => 'password',
        ]);

        $response->assertSessionHasErrors(['email' => 'ইমেইল বা পাসওয়ার্ড সঠিক নয়।']);
        $this->assertGuest();
    }

    public function test_customer_and_admin_login_pages_have_separate_forms_and_home_links(): void
    {
        $home = $this->get(route('home'));
        $customerLogin = $this->get(route('login'));
        $adminLogin = $this->get(route('admin.login'));

        $home->assertOk()->assertSee(route('login'))->assertSee(route('admin.login'));
        $customerLogin->assertOk()->assertSee('আপনার অ্যাকাউন্টে লগইন')->assertSee(route('login.store'));
        $adminLogin->assertOk()->assertSee('অ্যাডমিন প্যানেলে লগইন')->assertSee(route('admin.login.store'));
    }

    public function test_admin_login_page_remains_available_to_an_authenticated_customer(): void
    {
        $customer = User::factory()->create();

        $this->actingAs($customer)
            ->get(route('admin.login'))
            ->assertOk()
            ->assertSee('অ্যাডমিন প্যানেলে লগইন');
    }

    public function test_customer_can_switch_to_admin_by_using_admin_login(): void
    {
        $customer = User::factory()->create();
        $admin = User::factory()->admin()->create([
            'email' => 'admin@example.com',
        ]);

        $response = $this->actingAs($customer)->post(route('admin.login.store'), [
            'email' => $admin->email,
            'password' => 'password',
        ]);

        $response->assertRedirectToRoute('admin.dashboard');
        $this->assertAuthenticatedAs($admin);
    }
}
