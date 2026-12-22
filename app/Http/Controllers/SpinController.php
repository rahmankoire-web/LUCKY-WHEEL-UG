<?php

namespace App\Http\Controllers;

use App\Models\SpinRecord;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class SpinController extends Controller
{
    public function index()
    {
        $balance = (int) (auth()->user()->virtual_balance ?? session('demo_balance', 10000));
        return view('game', ['balance' => $balance]);
    }
    public function play(Request $request)
    {
        return $this->spin($request);
    }

    public function spin(Request $request)
    {
        $bet = (int) $request->input('bet_amount', 1000);
        $bet = max(100, min($bet, 100000));
        $balance = (int) session('demo_balance', 10000);
        if ($balance < $bet) {
            return redirect()->back()->with('message', 'Insufficient virtual credits. Lower your bet.');
        }
        // Take stake first - like real games
        $balance -= $bet;
        // Weighted outcomes - mostly losing, like real money games
        $roll = rand(1, 100);
        if ($roll <= 50) { $mult = 0; }
        elseif ($roll <= 70) { $mult = 0.5; }
        elseif ($roll <= 85) { $mult = 1; }
        elseif ($roll <= 95) { $mult = 2; }
        elseif ($roll <= 99) { $mult = 5; }
        else { $mult = 10; }
        $payout = (int) ($bet * $mult);
        $balance += $payout;
        session(['demo_balance' => $balance]);
        if (auth()->check()) { auth()->user()->update(['virtual_balance' => $balance]); }
        SpinRecord::create(['user_id' => Auth::id() ?? 1, 'spin_cost' => $bet, 'reward' => $payout, 'result' => $payout > 0 ? 'Win' : 'Loss']);
        if ($mult == 0) {
            $msg = "You lost UGX " . number_format($bet) . ". Try again!";
        } elseif ($mult < 1) {
            $msg = "Small win! You got back UGX " . number_format($payout) . " from your UGX " . number_format($bet) . " bet.";
        } elseif ($mult == 1) {
            $msg = "You got your bet back! UGX " . number_format($payout) . ".";
        } else {
            $msg = "BIG WIN! You won UGX " . number_format($payout) . " from a UGX " . number_format($bet) . " bet! (" . $mult . "x)";
        }
        if ($request->ajax() || $request->wantsJson()) {
            return response()->json(['balance' => $balance, 'payout' => $payout, 'mult' => $mult, 'message' => $msg, 'bet' => $bet]);
        }
        return redirect()->back()->with('message', $msg)->with('spin_reward', $payout)->with('spin_bet', $bet)->with('spin_mult', $mult);
    }
}
