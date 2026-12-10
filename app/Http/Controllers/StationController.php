<?php

namespace App\Http\Controllers;

use App\Models\Message;
use App\Models\Order;
use App\Models\Product;
use App\Models\Station;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class StationController extends Controller
{
    private function currentStation(): Station
    {
        $station = Auth::user()->station;
        if (!$station) {
            $station = Station::create([
                'user_id' => Auth::id(),
                'name' => Auth::user()->name . "'s Water Station",
                'owner_name' => Auth::user()->name,
                'location' => Auth::user()->location ?? 'Surigao City',
                'email' => Auth::user()->email,
                'status' => 'Open',
                'is_approved' => true,
            ]);
        }

        return $station;
    }

    // Registration 4-Step Flow
    public function registerWelcome(): View
    {
        return view('station.register.welcome');
    }

    public function registerBasicInfo(): View
    {
        return view('station.register.basic-info');
    }

    public function storeBasicInfo(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'owner_name' => ['required', 'string', 'max:255'],
            'contact_number' => ['required', 'string', 'max:30'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'location' => ['required', 'string', 'max:255'],
            'password' => ['required', 'string', 'min:6'],
        ]);

        $request->session()->put('station_reg.basic', $validated);

        return redirect()->route('station.register.business-details');
    }

    public function registerBusinessDetails(): View
    {
        return view('station.register.business-details');
    }

    public function storeBusinessDetails(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'station_type' => ['required', 'string', 'max:100'],
            'open_time' => ['required', 'string', 'max:20'],
            'close_time' => ['required', 'string', 'max:20'],
            'description' => ['nullable', 'string', 'max:1000'],
        ]);

        $request->session()->put('station_reg.business', $validated);

        return redirect()->route('station.register.documents');
    }

    public function registerDocuments(): View
    {
        return view('station.register.documents');
    }

    public function storeDocuments(Request $request): RedirectResponse
    {
        $basic = $request->session()->get('station_reg.basic');
        $business = $request->session()->get('station_reg.business', []);

        if ($basic) {
            DB::transaction(function () use ($basic, $business) {
                $user = User::create([
                    'name' => $basic['owner_name'],
                    'email' => $basic['email'],
                    'password' => Hash::make($basic['password']),
                    'role' => 'station',
                    'phone' => $basic['contact_number'],
                    'location' => $basic['location'],
                    'status' => 'Active',
                ]);

                $hours = ($business['open_time'] ?? '8:00 AM') . ' - ' . ($business['close_time'] ?? '8:00 PM');

                $station = Station::create([
                    'user_id' => $user->id,
                    'name' => $basic['name'],
                    'owner_name' => $basic['owner_name'],
                    'station_type' => $business['station_type'] ?? 'Purified & Mineral',
                    'location' => $basic['location'],
                    'contact_number' => $basic['contact_number'],
                    'email' => $basic['email'],
                    'business_hours' => $hours,
                    'description' => $business['description'] ?? null,
                    'status' => 'Pending',
                    'is_approved' => false,
                ]);

                Product::create([
                    'station_id' => $station->id,
                    'name' => '10L Water (Refill)',
                    'description' => 'Purified drinking water',
                    'price' => 45.00,
                    'stock' => 100,
                    'status' => 'Active',
                ]);

                Auth::login($user);
            });

            $request->session()->forget('station_reg');
        }

        return redirect()->route('station.register.submitted');
    }

    public function registerSubmitted(): View
    {
        return view('station.register.submitted');
    }

    // Station Dashboard & Modules
    public function dashboard(): View
    {
        $station = $this->currentStation();
        $todayOrders = $station->orders()->whereDate('created_at', today())->count();
        $totalSales = $station->orders()->where('status', '!=', 'Cancelled')->sum('total');
        $pendingOrders = $station->orders()->whereIn('status', ['Pending', 'Processing'])->count();
        $totalProducts = $station->products()->count();
        $recentOrders = $station->orders()->with(['customer', 'items'])->latest()->take(5)->get();

        return view('station.dashboard', compact('station', 'todayOrders', 'totalSales', 'pendingOrders', 'totalProducts', 'recentOrders'));
    }

    public function orders(Request $request): View
    {
        $station = $this->currentStation();
        $status = $request->query('status', 'all');

        $orders = $station->orders()
            ->with(['customer', 'items'])
            ->when($status !== 'all', fn ($q) => $q->where('status', $status))
            ->latest()
            ->get();

        $totalRevenue = $station->orders()->where('status', '!=', 'Cancelled')->sum('total');

        return view('station.orders', compact('station', 'orders', 'status', 'totalRevenue'));
    }

    public function updateOrderStatus(Request $request, Order $order): RedirectResponse
    {
        $station = $this->currentStation();
        if ($order->station_id !== $station->id) {
            abort(403);
        }

        $validated = $request->validate([
            'status' => ['required', 'string', 'in:Pending,Processing,On the way,Delivered,Cancelled'],
        ]);

        $stops = match ($validated['status']) {
            'Delivered' => 0,
            'On the way' => 2,
            default => $order->stops_remaining,
        };

        $wasCancelled = $order->status === 'Cancelled';

        $order->update([
            'status' => $validated['status'],
            'stops_remaining' => $stops,
        ]);

        if ($validated['status'] === 'Delivered' && $order->transaction) {
            $order->transaction->update(['status' => 'Paid']);
        } elseif ($validated['status'] === 'Cancelled' && !$wasCancelled) {
            $order->loadMissing('items.product', 'transaction');
            foreach ($order->items as $item) {
                if ($item->product) {
                    $item->product->increment('stock', $item->quantity);
                }
            }
            if ($order->transaction) {
                $order->transaction->update(['status' => 'Refunded']);
            }
        }

        return back()->with('success', "Order {$order->order_code} marked as {$validated['status']}.");
    }

    public function products(): View
    {
        $station = $this->currentStation();
        $products = $station->products()->latest()->get();

        return view('station.products', compact('station', 'products'));
    }

    public function storeProduct(Request $request): RedirectResponse
    {
        $station = $this->currentStation();

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:255'],
            'price' => ['required', 'numeric', 'min:1'],
            'stock' => ['required', 'integer', 'min:0'],
            'status' => ['required', 'string', 'in:Active,Inactive'],
        ]);

        $station->products()->create($validated);

        return back()->with('success', 'Product added successfully!');
    }

    public function updateProduct(Request $request, Product $product): RedirectResponse
    {
        $station = $this->currentStation();
        if ($product->station_id !== $station->id) {
            abort(403);
        }

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:255'],
            'price' => ['required', 'numeric', 'min:1'],
            'stock' => ['required', 'integer', 'min:0'],
            'status' => ['required', 'string', 'in:Active,Inactive'],
        ]);

        $product->update($validated);

        return back()->with('success', 'Product updated successfully!');
    }

    public function destroyProduct(Product $product): RedirectResponse
    {
        $station = $this->currentStation();
        if ($product->station_id !== $station->id) {
            abort(403);
        }

        $product->delete();

        return back()->with('success', 'Product removed.');
    }

    public function profile(): View
    {
        $station = $this->currentStation();
        return view('station.profile', compact('station'));
    }

    public function updateProfile(Request $request): RedirectResponse
    {
        $station = $this->currentStation();

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'location' => ['required', 'string', 'max:255'],
            'contact_number' => ['required', 'string', 'max:30'],
            'business_hours' => ['required', 'string', 'max:100'],
            'station_type' => ['required', 'string', 'max:100'],
            'description' => ['nullable', 'string', 'max:1000'],
            'status' => ['required', 'string', 'in:Open,Offline,Closing Soon'],
        ]);

        $station->update($validated);

        return back()->with('success', 'Store profile updated!');
    }

    public function earnings(): View
    {
        $station = $this->currentStation();
        $totalEarnings = $station->orders()->where('status', 'Delivered')->sum('total');
        $totalOrders = $station->orders()->count();
        $completedOrders = $station->orders()->where('status', 'Delivered')->count();
        $averageOrder = $totalOrders > 0 ? $station->orders()->avg('total') : 0;
        $transactions = Transaction::whereHas('order', fn ($q) => $q->where('station_id', $station->id))
            ->latest()
            ->get();

        return view('station.earnings', compact('station', 'totalEarnings', 'totalOrders', 'completedOrders', 'averageOrder', 'transactions'));
    }

    public function messages(Request $request): View
    {
        $station = $this->currentStation();
        $customers = User::where('role', 'customer')->get();
        $activeCustomerId = $request->query('customer_id') ?? $customers->first()?->id;
        $activeCustomer = $activeCustomerId ? User::find($activeCustomerId) : null;

        $messages = collect();
        if ($activeCustomer) {
            $userId = Auth::id();
            $otherId = $activeCustomer->id;
            $messages = Message::where(function ($q) use ($userId, $otherId) {
                $q->where('sender_id', $userId)->where('receiver_id', $otherId);
            })->orWhere(function ($q) use ($userId, $otherId) {
                $q->where('sender_id', $otherId)->where('receiver_id', $userId);
            })->orderBy('created_at')->get();
        }

        return view('station.messages', compact('station', 'customers', 'activeCustomer', 'messages'));
    }

    public function sendMessage(Request $request): RedirectResponse
    {
        $station = $this->currentStation();

        $validated = $request->validate([
            'receiver_id' => ['required', 'exists:users,id'],
            'body' => ['required', 'string', 'max:1000'],
        ]);

        Message::create([
            'sender_id' => Auth::id(),
            'receiver_id' => $validated['receiver_id'],
            'station_id' => $station->id,
            'body' => $validated['body'],
        ]);

        return redirect()->route('station.messages', ['customer_id' => $validated['receiver_id']]);
    }

    public function notifications(): View
    {
        $station = $this->currentStation();
        $recentOrders = $station->orders()->with('customer')->latest()->take(5)->get();
        $lowStockProducts = $station->products()->where('stock', '<', 40)->get();

        return view('station.notifications', compact('station', 'recentOrders', 'lowStockProducts'));
    }

    public function settings(): View
    {
        $station = $this->currentStation();
        return view('station.settings', compact('station'));
    }

    public function account(): View
    {
        $user = Auth::user();
        $station = $this->currentStation();
        return view('station.account', compact('user', 'station'));
    }

    public function updateAccount(Request $request): RedirectResponse
    {
        $user = Auth::user();
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'phone' => ['nullable', 'string', 'max:30'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email,' . $user->id],
        ]);

        $user->update($validated);
        if ($user->station) {
            $user->station->update(['owner_name' => $validated['name']]);
        }

        return back()->with('success', 'Station account updated!');
    }
}
