<?php

namespace App\Http\Controllers;

use App\Models\DeliveryAddress;
use App\Models\Station;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function showCustomerLogin(): View
    {
        return view('customer.login');
    }

    public function customerLogin(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        if (Auth::attempt(['email' => $credentials['email'], 'password' => $credentials['password'], 'role' => 'customer'])) {
            if (Auth::user()->status === 'Suspended') {
                Auth::logout();
                return back()->withErrors(['email' => 'Your account has been suspended.'])->withInput();
            }

            $request->session()->regenerate();
            return redirect()->intended(route('customer.discover'));
        }

        return back()->withErrors([
            'email' => 'Invalid customer email or password.',
        ])->onlyInput('email');
    }

    public function showCustomerSignup(): View
    {
        return view('customer.signup');
    }

    public function customerSignup(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'phone' => ['required', 'string', 'max:30'],
            'password' => ['required', 'string', 'min:6'],
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'],
            'password' => Hash::make($validated['password']),
            'role' => 'customer',
            'location' => 'Surigao City',
            'status' => 'Active',
        ]);

        DeliveryAddress::create([
            'user_id' => $user->id,
            'label' => 'Home',
            'recipient_name' => $user->name,
            'address' => 'Surigao City',
            'phone' => $user->phone,
            'is_default' => true,
        ]);

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('customer.discover')->with('success', 'Welcome to AquaGo!');
    }

    public function showStationLogin(): View
    {
        return view('station.login');
    }

    public function stationLogin(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        if (Auth::attempt(['email' => $credentials['email'], 'password' => $credentials['password'], 'role' => 'station'])) {
            if (Auth::user()->status === 'Suspended') {
                Auth::logout();
                return back()->withErrors(['email' => 'Your station account has been suspended.'])->withInput();
            }

            $request->session()->regenerate();
            return redirect()->intended(route('station.dashboard'));
        }

        return back()->withErrors([
            'email' => 'Invalid station email or password.',
        ])->onlyInput('email');
    }

    public function showAdminLogin(): View
    {
        return view('admin.login');
    }

    public function adminLogin(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        if (Auth::attempt(['email' => $credentials['email'], 'password' => $credentials['password'], 'role' => 'admin'])) {
            $request->session()->regenerate();
            return redirect()->intended(route('admin.dashboard'));
        }

        return back()->withErrors([
            'email' => 'Invalid administrator credentials.',
        ])->onlyInput('email');
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('intro');
    }
}
