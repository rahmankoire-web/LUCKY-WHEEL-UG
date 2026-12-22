<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\SpinRecord;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    public function register(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:100',
            'email' => 'required|email|max:150|unique:users,email',
            'password' => 'required|min:8|confirmed',
        ]);

        $user = User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
            'virtual_balance' => 10000,
            'is_admin' => false,
            'is_suspended' => false,
        ]);

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('dashboard');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
        ]);

        if (!Auth::attempt($credentials)) {
            throw ValidationException::withMessages([
                'email' => 'Incorrect email or password.',
            ]);
        }

        $user = Auth::user();

        if (!$user->is_admin && $user->is_suspended) {
            Auth::logout();

            $request->session()->invalidate();
            $request->session()->regenerateToken();

            throw ValidationException::withMessages([
                'email' => 'Your account has been suspended. Contact the administrator.',
            ]);
        }

        $request->session()->regenerate();

        return redirect()->intended(route('dashboard'));
    }

    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }

    public function dashboard()
    {
        $user = Auth::user();

        $query = SpinRecord::where('user_id', $user->id);

        $totalSpins = (clone $query)->count();
        $totalRewards = (clone $query)->sum('reward');
        $totalSpent = (clone $query)->sum('spin_cost');

        $recentSpins = (clone $query)
            ->latest()
            ->take(5)
            ->get();

        return view('dashboard', ['balance' => session('demo_balance', 10000)], compact(
            'user',
            'totalSpins',
            'totalRewards',
            'totalSpent',
            'recentSpins'
        ));
    }

    public function history()
    {
        $spins = SpinRecord::where('user_id', Auth::id())
            ->latest()
            ->paginate(20);

        return view('history', compact('spins'));
    }
}
