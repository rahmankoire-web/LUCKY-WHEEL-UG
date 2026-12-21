<?php

namespace App\Http\Controllers;

use App\Models\SpinRecord;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Models\User;

class SpinController extends Controller
{
    public function play(Request $request)
    {
        $cost = 100;

        $prizes = [
            0, 50, 100, 200, 500, 1000
        ];

        $reward = $prizes[random_int(0, count($prizes) - 1)];

        if (Auth::check()) {
            $result = DB::transaction(function () use ($cost, $reward) {
                $user = User::whereKey(Auth::id())
                    ->lockForUpdate()
                    ->firstOrFail();

                if ($user->virtual_balance < $cost) {
                    return null;
                }

                $user->virtual_balance =
                    $user->virtual_balance - $cost + $reward;

                $user->save();

                SpinRecord::create([
                    'user_id' => $user->id,
                    'spin_cost' => $cost,
                    'reward' => $reward,
                    'result' => 'UGX ' . $reward,
                ]);

                return $user->virtual_balance;
            });

            if ($result === null) {
                return response()->json([
                    'message' => 'Insufficient virtual credits.'
                ], 422);
            }

            $balance = $result;
        } else {
            $balance = (int) $request->session()
                ->get('demo_balance', 10000);

            if ($balance < $cost) {
                return response()->json([
                    'message' => 'Insufficient virtual credits.'
                ], 422);
            }

            $balance = $balance - $cost + $reward;

            $request->session()->put('demo_balance', $balance);
        }

        return response()->json([
            'success' => true,
            'reward' => $reward,
            'balance' => $balance,
            'message' => 'You won UGX ' . number_format($reward)
        ]);
    }
}
