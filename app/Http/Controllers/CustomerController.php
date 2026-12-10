<?php

namespace App\Http\Controllers;

use App\Models\DeliveryAddress;
use App\Models\Message;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\Station;
use App\Models\Transaction;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\View\View;

class CustomerController extends Controller
{
    public function discover(Request $request): View
    {
        $search = $request->query('search');

        $stations = Station::where('is_approved', true)
            ->when($search, function ($query, $search) {
                $query->where('name', 'like', "%{$search}%")
                    ->orWhere('location', 'like', "%{$search}%");
            })
            ->orderByDesc('rating')
            ->get();

        $recentOrder = Order::with(['station', 'items'])
            ->where('customer_id', Auth::id())
            ->latest()
            ->first();

        return view('customer.discover', compact('stations', 'recentOrder', 'search'));
    }

    public function showOrder(Request $request): View
    {
        $stations = Station::where('is_approved', true)->get();
        $stationId = $request->query('station_id');
        $station = $stationId
            ? Station::with('products')->findOrFail($stationId)
            : Station::with('products')->where('is_approved', true)->first();

        $products = $station
            ? $station->products()->where('status', 'Active')->get()
            : collect();

        $addresses = Auth::user()->deliveryAddresses()->orderByDesc('is_default')->get();

        return view('customer.order', compact('station', 'stations', 'products', 'addresses'));
    }

    public function placeOrder(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'station_id' => ['required', 'exists:stations,id'],
            'delivery_address' => ['required', 'string', 'max:255'],
            'delivery_notes' => ['nullable', 'string', 'max:255'],
            'payment_method' => ['required', 'string', 'in:Cash on delivery,GCash,Maya'],
            'quantities' => ['required', 'array'],
            'quantities.*' => ['integer', 'min:0'],
        ]);

        $itemsToCreate = [];
        $subtotal = 0;

        foreach ($validated['quantities'] as $productId => $qty) {
            if ((int) $qty <= 0) {
                continue;
            }
            $product = Product::where('station_id', $validated['station_id'])->find($productId);
            if ($product) {
                $lineTotal = $product->price * (int) $qty;
                $subtotal += $lineTotal;
                $itemsToCreate[] = [
                    'product' => $product,
                    'quantity' => (int) $qty,
                    'line_total' => $lineTotal,
                ];
            }
        }

        if (empty($itemsToCreate)) {
            return back()->withErrors(['quantities' => 'Please select at least 1 water container.']);
        }

        $deliveryFee = 20.00;
        $total = $subtotal + $deliveryFee;

        DB::transaction(function () use ($validated, $itemsToCreate, $subtotal, $deliveryFee, $total) {
            $orderCode = '#AG' . strtoupper(Str::random(6));

            $order = Order::create([
                'order_code' => $orderCode,
                'customer_id' => Auth::id(),
                'station_id' => $validated['station_id'],
                'delivery_address' => $validated['delivery_address'],
                'delivery_notes' => $validated['delivery_notes'] ?? null,
                'delivery_fee' => $deliveryFee,
                'subtotal' => $subtotal,
                'total' => $total,
                'payment_method' => $validated['payment_method'],
                'status' => 'Pending',
                'stops_remaining' => 3,
            ]);

            foreach ($itemsToCreate as $entry) {
                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $entry['product']->id,
                    'product_name' => $entry['product']->name,
                    'quantity' => $entry['quantity'],
                    'unit_price' => $entry['product']->price,
                    'line_total' => $entry['line_total'],
                ]);
                $entry['product']->decrement('stock', min($entry['product']->stock, $entry['quantity']));
            }

            Transaction::create([
                'tx_code' => 'TX-' . rand(10000, 99999),
                'order_id' => $order->id,
                'order_code' => $orderCode,
                'method' => $validated['payment_method'] === 'Cash on delivery' ? 'Cash' : $validated['payment_method'],
                'amount' => $total,
                'status' => $validated['payment_method'] === 'Cash on delivery' ? 'Pending' : 'Paid',
            ]);
        });

        return redirect()->route('customer.orders')->with('success', 'Order placed successfully!');
    }

    public function orders(Request $request): View
    {
        $filter = $request->query('status', 'all');

        $orders = Order::with(['station', 'items'])
            ->where('customer_id', Auth::id())
            ->when($filter === 'ongoing', fn ($q) => $q->whereIn('status', ['Pending', 'Processing', 'On the way']))
            ->when($filter === 'delivered', fn ($q) => $q->where('status', 'Delivered'))
            ->when($filter === 'cancelled', fn ($q) => $q->where('status', 'Cancelled'))
            ->latest()
            ->get();

        return view('customer.orders', compact('orders', 'filter'));
    }

    public function cancelOrder(Order $order): RedirectResponse
    {
        if ($order->customer_id !== Auth::id()) {
            abort(403);
        }

        if (in_array($order->status, ['Pending', 'Processing'])) {
            $order->loadMissing('items.product', 'transaction');
            foreach ($order->items as $item) {
                if ($item->product) {
                    $item->product->increment('stock', $item->quantity);
                }
            }
            if ($order->transaction) {
                $order->transaction->update(['status' => 'Refunded']);
            }
            $order->update(['status' => 'Cancelled']);
            return back()->with('success', "Order {$order->order_code} has been cancelled and stock restored.");
        }

        return back()->withErrors(['order' => 'Only pending or processing orders can be cancelled.']);
    }

    public function tracking(Request $request): View
    {
        $orderId = $request->query('order_id');
        $order = $orderId
            ? Order::with(['station', 'items'])->where('customer_id', Auth::id())->find($orderId)
            : Order::with(['station', 'items'])
                ->where('customer_id', Auth::id())
                ->whereIn('status', ['On the way', 'Processing', 'Pending'])
                ->latest()
                ->first();

        return view('customer.tracking', compact('order'));
    }

    public function saved(): View
    {
        $savedStations = Auth::user()->savedStations()->get();

        return view('customer.saved', compact('savedStations'));
    }

    public function toggleSaved(Station $station): RedirectResponse
    {
        $user = Auth::user();
        if ($user->savedStations()->where('station_id', $station->id)->exists()) {
            $user->savedStations()->detach($station->id);
            return back()->with('success', "{$station->name} removed from saved stations.");
        }

        $user->savedStations()->attach($station->id);
        return back()->with('success', "{$station->name} added to saved stations.");
    }

    public function messages(Request $request): View
    {
        $stations = Station::where('is_approved', true)->whereNotNull('user_id')->get();
        $activeStationId = $request->query('station_id') ?? $stations->first()?->id;
        $activeStation = $activeStationId ? Station::with('user')->find($activeStationId) : null;

        $messages = collect();
        if ($activeStation && $activeStation->user_id) {
            $userId = Auth::id();
            $otherId = $activeStation->user_id;
            $messages = Message::where(function ($q) use ($userId, $otherId) {
                $q->where('sender_id', $userId)->where('receiver_id', $otherId);
            })->orWhere(function ($q) use ($userId, $otherId) {
                $q->where('sender_id', $otherId)->where('receiver_id', $userId);
            })->orderBy('created_at')->get();
        }

        return view('customer.messages', compact('stations', 'activeStation', 'messages'));
    }

    public function sendMessage(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'station_id' => ['required', 'exists:stations,id'],
            'body' => ['required', 'string', 'max:1000'],
        ]);

        $station = Station::findOrFail($validated['station_id']);
        if (!$station->user_id) {
            return back()->withErrors(['body' => 'This station is not linked to a staff account yet.']);
        }

        Message::create([
            'sender_id' => Auth::id(),
            'receiver_id' => $station->user_id,
            'station_id' => $station->id,
            'body' => $validated['body'],
        ]);

        return redirect()->route('customer.messages', ['station_id' => $station->id]);
    }

    public function account(): View
    {
        $user = Auth::user();
        $addresses = $user->deliveryAddresses()->orderByDesc('is_default')->get();

        return view('customer.account', compact('user', 'addresses'));
    }

    public function updateProfile(Request $request): RedirectResponse
    {
        $user = Auth::user();

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email,' . $user->id],
            'phone' => ['nullable', 'string', 'max:30'],
            'date_of_birth' => ['nullable', 'date'],
        ]);

        $user->update($validated);

        return back()->with('success', 'Personal information updated!');
    }

    public function updatePassword(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'current_password' => ['required', 'string'],
            'password' => ['required', 'string', 'min:6', 'confirmed'],
        ]);

        $user = Auth::user();
        if (!Hash::check($validated['current_password'], $user->password)) {
            return back()->withErrors(['current_password' => 'Current password is incorrect.']);
        }

        $user->update(['password' => Hash::make($validated['password'])]);

        return back()->with('success', 'Password changed successfully!');
    }

    public function storeAddress(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'label' => ['required', 'string', 'max:50'],
            'recipient_name' => ['required', 'string', 'max:255'],
            'address' => ['required', 'string', 'max:500'],
            'phone' => ['required', 'string', 'max:30'],
        ]);

        Auth::user()->deliveryAddresses()->create($validated);

        return redirect()->route('customer.account', ['tab' => 'addresses'])->with('success', 'New delivery address added!');
    }

    public function updateAddress(Request $request, DeliveryAddress $address): RedirectResponse
    {
        if ($address->user_id !== Auth::id()) {
            abort(403);
        }

        $validated = $request->validate([
            'label' => ['required', 'string', 'max:50'],
            'recipient_name' => ['required', 'string', 'max:255'],
            'address' => ['required', 'string', 'max:500'],
            'phone' => ['required', 'string', 'max:30'],
        ]);

        $address->update($validated);

        return redirect()->route('customer.account', ['tab' => 'addresses'])->with('success', 'Delivery address updated!');
    }

    public function destroyAddress(DeliveryAddress $address): RedirectResponse
    {
        if ($address->user_id !== Auth::id()) {
            abort(403);
        }

        $address->delete();

        return redirect()->route('customer.account', ['tab' => 'addresses'])->with('success', 'Delivery address deleted.');
    }
}
