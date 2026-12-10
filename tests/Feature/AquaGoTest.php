<?php

namespace Tests\Feature;

use App\Models\DeliveryAddress;
use App\Models\Order;
use App\Models\Product;
use App\Models\Report;
use App\Models\Station;
use App\Models\SupportTicket;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AquaGoTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_unauthenticated_users_are_redirected_to_role_login(): void
    {
        $this->get('/customer/discover')->assertRedirect('/customer/login');
        $this->get('/station/dashboard')->assertRedirect('/station/login');
        $this->get('/admin/dashboard')->assertRedirect('/admin/login');
    }

    public function test_customer_can_login_and_access_customer_pages(): void
    {
        $response = $this->post('/customer/login', [
            'email' => 'pikachu@gmail.com',
            'password' => 'password',
        ]);

        $response->assertRedirect('/customer/discover');
        $this->assertAuthenticated();

        $this->get('/customer/discover')->assertOk();
        $this->get('/customer/order')->assertOk();
        $this->get('/customer/orders')->assertOk();
        $this->get('/customer/tracking')->assertOk();
        $this->get('/customer/saved')->assertOk();
        $this->get('/customer/messages')->assertOk();
        $this->get('/customer/account')->assertOk();

        // Wrong role blocked from admin
        $this->get('/admin/dashboard')->assertRedirect('/customer/discover');
    }

    public function test_customer_can_signup_place_order_and_manage_addresses(): void
    {
        $this->post('/customer/signup', [
            'name' => 'Ash Ketchum',
            'email' => 'ash@example.com',
            'phone' => '+63 917 000 1111',
            'password' => 'secret123',
        ])->assertRedirect('/customer/discover');

        $user = User::where('email', 'ash@example.com')->firstOrFail();
        $station = Station::where('is_approved', true)->firstOrFail();
        $product = $station->products()->firstOrFail();

        // Place order
        $this->post('/customer/order', [
            'station_id' => $station->id,
            'delivery_address' => 'Pallet Town, Surigao City',
            'payment_method' => 'Cash on delivery',
            'quantities' => [$product->id => 2],
        ])->assertRedirect('/customer/orders');

        $order = Order::where('customer_id', $user->id)->firstOrFail();
        $this->assertEquals('Pending', $order->status);

        // Cancel order
        $this->patch("/customer/orders/{$order->id}/cancel")->assertRedirect();
        $this->assertEquals('Cancelled', $order->fresh()->status);

        // Address CRUD
        $this->post('/customer/account/addresses', [
            'label' => 'Office',
            'recipient_name' => 'Ash',
            'address' => 'Gym Street',
            'phone' => '09171234567',
        ])->assertRedirect();

        $address = DeliveryAddress::where('user_id', $user->id)->where('label', 'Office')->firstOrFail();

        $this->put("/customer/account/addresses/{$address->id}", [
            'label' => 'Home',
            'recipient_name' => 'Ash Updated',
            'address' => 'New Street',
            'phone' => '09171234567',
        ])->assertRedirect();
        $this->assertEquals('New Street', $address->fresh()->address);

        $this->delete("/customer/account/addresses/{$address->id}")->assertRedirect();
        $this->assertDatabaseMissing('delivery_addresses', ['id' => $address->id]);
    }

    public function test_station_can_login_and_perform_crud_on_products_orders_and_profile(): void
    {
        $this->post('/station/login', [
            'email' => 'bluewave.refilling@gmail.com',
            'password' => 'password',
        ])->assertRedirect('/station/dashboard');

        $this->get('/station/dashboard')->assertOk();
        $this->get('/station/orders')->assertOk();
        $this->get('/station/products')->assertOk();
        $this->get('/station/profile')->assertOk();
        $this->get('/station/earnings')->assertOk();
        $this->get('/station/messages')->assertOk();
        $this->get('/station/notifications')->assertOk();
        $this->get('/station/account')->assertOk();

        // Product CRUD
        $this->post('/station/products', [
            'name' => '15L Alkaline Jug',
            'description' => 'Fresh alkaline',
            'price' => 60,
            'stock' => 40,
            'status' => 'Active',
        ])->assertRedirect();

        $product = Product::where('name', '15L Alkaline Jug')->firstOrFail();

        $this->put("/station/products/{$product->id}", [
            'name' => '15L Alkaline Jug Updated',
            'description' => 'Fresh alkaline',
            'price' => 65,
            'stock' => 35,
            'status' => 'Active',
        ])->assertRedirect();
        $this->assertEquals('15L Alkaline Jug Updated', $product->fresh()->name);

        $this->delete("/station/products/{$product->id}")->assertRedirect();
        $this->assertDatabaseMissing('products', ['id' => $product->id]);

        // Order status update
        $station = User::where('email', 'bluewave.refilling@gmail.com')->first()->station;
        $order = $station->orders()->firstOrFail();
        $this->patch("/station/orders/{$order->id}/status", ['status' => 'Delivered'])->assertRedirect();
        $this->assertEquals('Delivered', $order->fresh()->status);
    }

    public function test_admin_can_login_and_perform_crud_across_management_modules(): void
    {
        $this->post('/admin/login', [
            'email' => 'admin@aquago.ph',
            'password' => 'password',
        ])->assertRedirect('/admin/dashboard');

        $this->get('/admin/dashboard')->assertOk();
        $this->get('/admin/users')->assertOk();
        $this->get('/admin/stations')->assertOk();
        $this->get('/admin/orders')->assertOk();
        $this->get('/admin/reports')->assertOk();
        $this->get('/admin/transactions')->assertOk();
        $this->get('/admin/messages')->assertOk();
        $this->get('/admin/settings')->assertOk();
        $this->get('/admin/account')->assertOk();

        // Users CRUD
        $this->post('/admin/users', [
            'name' => 'New Test User',
            'email' => 'newuser@aquago.ph',
            'role' => 'customer',
            'location' => 'Surigao',
            'password' => 'password123',
        ])->assertRedirect();

        $newUser = User::where('email', 'newuser@aquago.ph')->firstOrFail();
        $this->put("/admin/users/{$newUser->id}", [
            'name' => 'Edited User',
            'email' => 'newuser@aquago.ph',
            'role' => 'customer',
            'status' => 'Suspended',
            'location' => 'Surigao',
        ])->assertRedirect();
        $this->assertEquals('Suspended', $newUser->fresh()->status);

        $this->delete("/admin/users/{$newUser->id}")->assertRedirect();
        $this->assertDatabaseMissing('users', ['id' => $newUser->id]);

        // Approve pending station
        $pendingStation = Station::where('is_approved', false)->firstOrFail();
        $this->patch("/admin/stations/{$pendingStation->id}/approve")->assertRedirect();
        $this->assertTrue($pendingStation->fresh()->is_approved);

        // Update report & ticket
        $report = Report::firstOrFail();
        $this->patch("/admin/reports/{$report->id}/status", ['status' => 'Resolved'])->assertRedirect();
        $this->assertEquals('Resolved', $report->fresh()->status);

        $ticket = SupportTicket::firstOrFail();
        $this->patch("/admin/messages/{$ticket->id}/status", ['status' => 'Resolved'])->assertRedirect();
        $this->assertEquals('Resolved', $ticket->fresh()->status);
    }
}
