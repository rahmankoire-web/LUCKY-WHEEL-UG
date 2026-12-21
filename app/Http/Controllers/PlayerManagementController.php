<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PlayerManagementController extends Controller
{
    private function authorizeAdmin(): void
    {
        abort_unless(
            auth()->check() && auth()->user()->is_admin,
            403,
            'Administrator access required.'
        );
    }

    public function index(Request $request)
    {
        $this->authorizeAdmin();

        $search = $request->input('search');

        $players = DB::table('users')
            ->when($search, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                      ->orWhere('email', 'like', "%{$search}%");
                });
            })
            ->orderByDesc('created_at')
            ->paginate(15)
            ->withQueryString();

        return view('admin.players', compact('players', 'search'));
    }

    public function toggleSuspension($id)
    {
        $this->authorizeAdmin();

        $player = DB::table('users')->where('id', $id)->first();

        abort_unless($player, 404, 'Player not found.');

        if ($player->is_admin) {
            return back()->with('error', 'Administrator accounts cannot be suspended here.');
        }

        $newStatus = !$player->is_suspended;

        DB::table('users')
            ->where('id', $id)
            ->update(['is_suspended' => $newStatus]);

        return back()->with(
            'success',
            $newStatus
                ? 'Player account suspended successfully.'
                : 'Player account reactivated successfully.'
        );
    }
}
