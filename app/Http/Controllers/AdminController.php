<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Report;
use App\Models\Station;
use App\Models\SupportTicket;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class AdminController extends Controller
{
    public function dashboard(): View
    {
        $todayOrders = Order::whereDate('created_at', today())->count();
        $totalSales = Order::where('status', '!=', 'Cancelled')->sum('total');
        $pendingApplications = Station::where('is_approved', false)->count();
        $reportedIssues = Report::where('status', '!=', 'Resolved')->count();
        $recentOrders = Order::with(['customer', 'station'])->latest()->take(4)->get();
        $openTickets = SupportTicket::where('status', '!=', 'Resolved')->count();

        return view('admin.dashboard', compact(
            'todayOrders',
            'totalSales',
            'pendingApplications',
            'reportedIssues',
            'recentOrders',
            'openTickets'
        ));
    }

    // Users CRUD
    public function users(Request $request): View
    {
        $search = $request->query('search');
        $users = User::when($search, function ($q, $search) {
            $q->where('name', 'like', "%{$search}%")
                ->orWhere('email', 'like', "%{$search}%");
        })->latest()->get();

        $totalUsers = User::count();
        $activeUsers = User::where('status', 'Active')->count();
        $newThisMonth = User::whereMonth('created_at', now()->month)->count();
        $suspendedUsers = User::where('status', 'Suspended')->count();

        return view('admin.users', compact('users', 'search', 'totalUsers', 'activeUsers', 'newThisMonth', 'suspendedUsers'));
    }

    public function storeUser(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'role' => ['required', 'string', 'in:customer,station,admin'],
            'phone' => ['nullable', 'string', 'max:30'],
            'location' => ['nullable', 'string', 'max:255'],
            'password' => ['required', 'string', 'min:6'],
        ]);

        $validated['password'] = Hash::make($validated['password']);
        $validated['status'] = 'Active';

        User::create($validated);

        return back()->with('success', 'User created successfully!');
    }

    public function updateUser(Request $request, User $user): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email,' . $user->id],
            'role' => ['required', 'string', 'in:customer,station,admin'],
            'status' => ['required', 'string', 'in:Active,Suspended'],
            'location' => ['nullable', 'string', 'max:255'],
        ]);

        $user->update($validated);

        return back()->with('success', "User {$user->name} updated!");
    }

    public function destroyUser(User $user): RedirectResponse
    {
        if ($user->id === Auth::id()) {
            return back()->withErrors(['user' => 'You cannot delete your own administrator account.']);
        }

        $user->delete();

        return back()->with('success', 'User deleted.');
    }

    // Water Stations CRUD
    public function stations(): View
    {
        $stations = Station::withCount('orders')->latest()->get();
        $totalStations = $stations->count();
        $openStations = $stations->where('status', 'Open')->count();
        $pendingStations = $stations->where('is_approved', false)->count();
        $offlineStations = $stations->where('status', 'Offline')->count();

        return view('admin.stations', compact('stations', 'totalStations', 'openStations', 'pendingStations', 'offlineStations'));
    }

    public function storeStation(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'owner_name' => ['required', 'string', 'max:255'],
            'location' => ['required', 'string', 'max:255'],
            'contact_number' => ['nullable', 'string', 'max:30'],
            'status' => ['required', 'string', 'in:Open,Offline,Pending'],
        ]);

        $validated['is_approved'] = $validated['status'] !== 'Pending';
        Station::create($validated);

        return back()->with('success', 'Water station added!');
    }

    public function updateStation(Request $request, Station $station): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'owner_name' => ['required', 'string', 'max:255'],
            'location' => ['required', 'string', 'max:255'],
            'status' => ['required', 'string', 'in:Open,Offline,Pending,Closing Soon'],
            'is_approved' => ['required', 'boolean'],
        ]);

        $station->update($validated);

        return back()->with('success', "Station {$station->name} updated!");
    }

    public function approveStation(Station $station): RedirectResponse
    {
        $station->update([
            'is_approved' => true,
            'status' => 'Open',
        ]);

        return back()->with('success', "{$station->name} has been approved and is now Open.");
    }

    public function destroyStation(Station $station): RedirectResponse
    {
        $station->delete();

        return back()->with('success', 'Water station deleted.');
    }

    // Orders CRUD
    public function orders(): View
    {
        $orders = Order::with(['customer', 'station'])->latest()->get();
        $totalOrders = $orders->count();
        $todayOrders = Order::whereDate('created_at', today())->count();
        $inProgressOrders = $orders->whereIn('status', ['Pending', 'Processing', 'On the way'])->count();
        $completedOrders = $orders->where('status', 'Delivered')->count();

        return view('admin.orders', compact('orders', 'totalOrders', 'todayOrders', 'inProgressOrders', 'completedOrders'));
    }

    public function updateOrderStatus(Request $request, Order $order): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', 'string', 'in:Pending,Processing,On the way,Delivered,Cancelled'],
        ]);

        $order->update(['status' => $validated['status']]);

        return back()->with('success', "Order {$order->order_code} updated to {$validated['status']}.");
    }

    public function destroyOrder(Order $order): RedirectResponse
    {
        $order->delete();

        return back()->with('success', 'Order deleted.');
    }

    // Reports
    public function reports(): View
    {
        $reports = Report::latest()->get();
        $openReports = $reports->where('status', 'Open')->count();
        $underReview = $reports->where('status', 'Under Review')->count();
        $resolvedReports = $reports->where('status', 'Resolved')->count();
        $thisMonth = Report::whereMonth('created_at', now()->month)->count();

        return view('admin.reports', compact('reports', 'openReports', 'underReview', 'resolvedReports', 'thisMonth'));
    }

    public function updateReportStatus(Request $request, Report $report): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', 'string', 'in:Open,Under Review,Resolved'],
        ]);

        $report->update($validated);

        return back()->with('success', 'Report status updated.');
    }

    // Transactions
    public function transactions(): View
    {
        $transactions = Transaction::latest()->get();
        $grossVolume = $transactions->where('status', 'Paid')->sum('amount');
        $platformRevenue = $grossVolume * 0.10;
        $refunds = $transactions->where('status', 'Refunded')->sum('amount');
        $pendingPayouts = $transactions->where('status', 'Pending')->sum('amount');

        return view('admin.transactions', compact('transactions', 'grossVolume', 'platformRevenue', 'refunds', 'pendingPayouts'));
    }

    // Support Messages
    public function messages(): View
    {
        $tickets = SupportTicket::latest()->get();
        $openConversations = $tickets->where('status', 'Open')->count();
        $waitingReply = $tickets->where('status', 'Waiting')->count();
        $resolvedToday = $tickets->where('status', 'Resolved')->count();
        $urgentCount = $tickets->where('is_urgent', true)->count();

        return view('admin.messages', compact('tickets', 'openConversations', 'waitingReply', 'resolvedToday', 'urgentCount'));
    }

    public function updateTicketStatus(Request $request, SupportTicket $ticket): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', 'string', 'in:Open,Waiting,Resolved'],
        ]);

        $ticket->update($validated);

        return back()->with('success', "Ticket {$ticket->ticket_code} updated.");
    }

    public function settings(): View
    {
        return view('admin.settings');
    }

    public function account(): View
    {
        $user = Auth::user();
        return view('admin.account', compact('user'));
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

        return back()->with('success', 'Administrator password updated!');
    }
}
