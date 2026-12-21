<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;

class AdminController extends Controller
{
    public function index()
    {
        abort_unless(auth()->check() && auth()->user()->is_admin, 403);

        $totalPlayers = DB::table('users')->count();

        $totalSpins = DB::table('spin_records')->count();

        $totalRewards = DB::table('spin_records')->sum('reward');

        $totalBalance = DB::table('users')->sum('virtual_balance');

        $players = DB::table('users')
            ->latest()
            ->limit(20)
            ->get();

        $history = DB::table('spin_records')
            ->leftJoin('users', 'spin_records.user_id', '=', 'users.id')
            ->select(
                'spin_records.*',
                'users.name as player_name',
                'users.email as player_email'
            )
            ->latest('spin_records.created_at')
            ->limit(30)
            ->get();

        return view('admin.dashboard', compact(
            'totalPlayers',
            'totalSpins',
            'totalRewards',
            'totalBalance',
            'players',
            'history'
        ));
    }
}
