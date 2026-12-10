<?php

namespace Database\Seeders;

use App\Models\DeliveryAddress;
use App\Models\Message;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\Report;
use App\Models\Station;
use App\Models\SupportTicket;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Users
        $customer = User::create([
            'name' => 'Pikachu Electric',
            'email' => 'pikachu@gmail.com',
            'password' => Hash::make('password'),
            'role' => 'customer',
            'phone' => '+63 912 345 6789',
            'location' => 'Canlanipa, Surigao City',
            'date_of_birth' => '2000-01-01',
            'status' => 'Active',
        ]);

        $customer2 = User::create([
            'name' => 'Maria Santos',
            'email' => 'maria@example.com',
            'password' => Hash::make('password'),
            'role' => 'customer',
            'phone' => '+63 917 222 3344',
            'location' => 'Surigao City',
            'status' => 'Active',
        ]);

        $stationOwner = User::create([
            'name' => 'Juan Dela Cruz',
            'email' => 'bluewave.refilling@gmail.com',
            'password' => Hash::make('password'),
            'role' => 'station',
            'phone' => '+63 912 345 6789',
            'location' => 'Canlanipa Road, Surigao City',
            'status' => 'Active',
        ]);

        $stationOwner2 = User::create([
            'name' => 'Carlos Ramos',
            'email' => 'aquapure@example.com',
            'password' => Hash::make('password'),
            'role' => 'station',
            'phone' => '+63 918 555 6677',
            'location' => 'Borromeo St., Surigao City',
            'status' => 'Active',
        ]);

        $admin = User::create([
            'name' => 'AquaGo Administrator',
            'email' => 'admin@aquago.ph',
            'password' => Hash::make('password'),
            'role' => 'admin',
            'phone' => '+63 900 111 2222',
            'location' => 'Surigao City',
            'status' => 'Active',
        ]);

        // 2. Stations
        $bluewave = Station::create([
            'user_id' => $stationOwner->id,
            'name' => 'BlueWave Water Refilling',
            'owner_name' => 'Juan Dela Cruz',
            'station_type' => 'Purified & Mineral',
            'location' => 'Canlanipa Road, Surigao City',
            'contact_number' => '+63 912 345 6789',
            'email' => 'bluewave.refilling@gmail.com',
            'business_hours' => '8:00 AM - 8:00 PM',
            'description' => 'Multi-stage reverse osmosis purified and alkaline mineral water refilling station.',
            'rating' => 4.9,
            'status' => 'Open',
            'is_approved' => true,
        ]);

        $aquagoStation = Station::create([
            'user_id' => $stationOwner2->id,
            'name' => 'AquaPure Station',
            'owner_name' => 'Carlos Ramos',
            'station_type' => 'Purified Water',
            'location' => 'Borromeo St., Surigao City',
            'contact_number' => '+63 918 555 6677',
            'email' => 'aquapure@example.com',
            'business_hours' => '7:00 AM - 7:00 PM',
            'description' => 'Clean, safe, and fast water delivery across Surigao City.',
            'rating' => 4.8,
            'status' => 'Open',
            'is_approved' => true,
        ]);

        $puredrop = Station::create([
            'user_id' => null,
            'name' => 'PureDrop',
            'owner_name' => 'Mark Tan',
            'station_type' => 'Alkaline & Purified',
            'location' => 'National Highway, Surigao City',
            'contact_number' => '+63 919 888 9900',
            'email' => 'puredrop@example.com',
            'business_hours' => '8:00 AM - 6:00 PM',
            'description' => 'Affordable water refilling for homes and offices.',
            'rating' => 4.6,
            'status' => 'Open',
            'is_approved' => true,
        ]);

        $crystalClear = Station::create([
            'user_id' => null,
            'name' => 'Crystal Clear',
            'owner_name' => 'Anne Lim',
            'station_type' => 'Mineral Water',
            'location' => 'Washington, Surigao City',
            'contact_number' => '+63 920 123 4567',
            'email' => 'crystal@example.com',
            'business_hours' => '8:00 AM - 7:00 PM',
            'description' => 'Fresh mineral water refilling.',
            'rating' => 4.5,
            'status' => 'Pending',
            'is_approved' => false,
        ]);

        // 3. Products
        $p1 = Product::create(['station_id' => $bluewave->id, 'name' => '5L Water', 'description' => 'Purified water • Container refill', 'price' => 25.00, 'stock' => 80, 'status' => 'Active']);
        $p2 = Product::create(['station_id' => $bluewave->id, 'name' => '10L Water', 'description' => 'Purified water • Container refill', 'price' => 45.00, 'stock' => 120, 'status' => 'Active']);
        $p3 = Product::create(['station_id' => $bluewave->id, 'name' => '20L Water (Slim Gallon)', 'description' => 'Purified water • Container refill', 'price' => 80.00, 'stock' => 50, 'status' => 'Active']);
        $p4 = Product::create(['station_id' => $bluewave->id, 'name' => '5 Gallon Round (Alkaline)', 'description' => 'Alkaline mineral refill', 'price' => 90.00, 'stock' => 30, 'status' => 'Active']);

        Product::create(['station_id' => $aquagoStation->id, 'name' => '10L Water', 'description' => 'Purified drinking water', 'price' => 40.00, 'stock' => 100, 'status' => 'Active']);
        Product::create(['station_id' => $aquagoStation->id, 'name' => '20L Slim Gallon', 'description' => 'Purified drinking water', 'price' => 70.00, 'stock' => 65, 'status' => 'Active']);
        Product::create(['station_id' => $puredrop->id, 'name' => '10L Water', 'description' => 'Alkaline refill', 'price' => 45.00, 'stock' => 90, 'status' => 'Active']);

        // 4. Delivery Addresses
        DeliveryAddress::create([
            'user_id' => $customer->id,
            'label' => 'Home',
            'recipient_name' => 'Pikachu Electric',
            'address' => 'Block 3, Lot 12, Canlanipa Homes, Surigao City',
            'phone' => '+63 912 345 6789',
            'is_default' => true,
        ]);

        DeliveryAddress::create([
            'user_id' => $customer->id,
            'label' => 'Office',
            'recipient_name' => 'Electric Corp Building',
            'address' => 'Unit 402, Rizal Street, Surigao City, 8400',
            'phone' => '+63 912 345 6789',
            'is_default' => false,
        ]);

        // 5. Saved Stations
        $customer->savedStations()->attach([$bluewave->id, $aquagoStation->id, $puredrop->id]);

        // 6. Orders & Transactions
        $order1 = Order::create([
            'order_code' => '#AG123456',
            'customer_id' => $customer->id,
            'station_id' => $bluewave->id,
            'delivery_address' => 'Block 3, Lot 12, Canlanipa Homes, Surigao City',
            'delivery_notes' => 'Please call when you arrive.',
            'delivery_fee' => 20.00,
            'subtotal' => 90.00,
            'total' => 110.00,
            'payment_method' => 'Cash on delivery',
            'status' => 'On the way',
            'stops_remaining' => 2,
        ]);
        OrderItem::create([
            'order_id' => $order1->id,
            'product_id' => $p2->id,
            'product_name' => '10L Water',
            'quantity' => 2,
            'unit_price' => 45.00,
            'line_total' => 90.00,
        ]);
        Transaction::create([
            'tx_code' => 'TX-98421',
            'order_id' => $order1->id,
            'order_code' => $order1->order_code,
            'method' => 'Cash',
            'amount' => 110.00,
            'status' => 'Pending',
        ]);

        $order2 = Order::create([
            'order_code' => '#AG123465',
            'customer_id' => $customer->id,
            'station_id' => $aquagoStation->id,
            'delivery_address' => 'Block 3, Lot 12, Canlanipa Homes, Surigao City',
            'delivery_fee' => 15.00,
            'subtotal' => 70.00,
            'total' => 85.00,
            'payment_method' => 'GCash',
            'status' => 'Delivered',
            'stops_remaining' => 0,
        ]);
        OrderItem::create([
            'order_id' => $order2->id,
            'product_id' => null,
            'product_name' => '20L Slim Gallon',
            'quantity' => 1,
            'unit_price' => 70.00,
            'line_total' => 70.00,
        ]);
        Transaction::create([
            'tx_code' => 'TX-98420',
            'order_id' => $order2->id,
            'order_code' => $order2->order_code,
            'method' => 'GCash',
            'amount' => 85.00,
            'status' => 'Paid',
        ]);

        $order3 = Order::create([
            'order_code' => '#AQT24567',
            'customer_id' => $customer2->id,
            'station_id' => $bluewave->id,
            'delivery_address' => 'Purok 2, Barangay Canlanipa, Surigao City',
            'delivery_fee' => 20.00,
            'subtotal' => 200.00,
            'total' => 220.00,
            'payment_method' => 'Maya',
            'status' => 'Processing',
            'stops_remaining' => 3,
        ]);
        OrderItem::create([
            'order_id' => $order3->id,
            'product_id' => $p2->id,
            'product_name' => '10L Water',
            'quantity' => 4,
            'unit_price' => 50.00,
            'line_total' => 200.00,
        ]);
        Transaction::create([
            'tx_code' => 'TX-98419',
            'order_id' => $order3->id,
            'order_code' => $order3->order_code,
            'method' => 'Maya',
            'amount' => 220.00,
            'status' => 'Paid',
        ]);

        // 7. Messages
        Message::create([
            'sender_id' => $stationOwner->id,
            'receiver_id' => $customer->id,
            'station_id' => $bluewave->id,
            'body' => 'Good morning! Your order #AG123456 has been prepared and is loaded on Multicab #04.',
        ]);
        Message::create([
            'sender_id' => $customer->id,
            'receiver_id' => $stationOwner->id,
            'station_id' => $bluewave->id,
            'body' => 'Thanks for the update! Please ring the doorbell upon arrival, the payment is ready.',
        ]);

        // 8. Reports
        Report::create([
            'reporter_id' => $customer2->id,
            'reporter_name' => 'Maria Santos',
            'title' => 'Station unavailable during operating hours',
            'category' => 'Station',
            'description' => 'Tried ordering from Crystal Clear at 2 PM but no response.',
            'status' => 'Open',
        ]);
        Report::create([
            'reporter_id' => $customer->id,
            'reporter_name' => 'Pikachu Electric',
            'title' => 'Late delivery inquiry',
            'category' => 'Delivery',
            'description' => 'Truck delayed by rain.',
            'status' => 'Resolved',
        ]);

        // 9. Support Tickets
        SupportTicket::create([
            'ticket_code' => '#SUP-2018',
            'sender_name' => 'Maria Santos',
            'topic' => 'Order delayed',
            'last_message' => 'Can I check when my order #AQT24567 will arrive?',
            'status' => 'Open',
            'is_urgent' => true,
        ]);
        SupportTicket::create([
            'ticket_code' => '#SUP-2017',
            'sender_name' => 'BlueWave Station',
            'topic' => 'Payout question',
            'last_message' => 'When is the weekly GCash payout processed?',
            'status' => 'Waiting',
            'is_urgent' => false,
        ]);
    }
}
