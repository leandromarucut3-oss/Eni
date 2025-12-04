<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RealtimeController extends Controller
{
    /**
     * Get real-time user data for polling updates
     */
    public function getUserData(Request $request)
    {
        $user = Auth::user();

        if (!$user) {
            return response()->json(['error' => 'Unauthorized'], 401);
        }

        // Get current stats
        $balance = $user->accountBalance();
        $dailyInterest = $user->dailyInterestLogs()
            ->whereDate('created_at', today())
            ->sum('interest_amount');

        // Get new achievements unlocked today
        $newAchievements = $user->achievements()
            ->where('unlocked', true)
            ->whereDate('unlocked_at', today())
            ->get()
            ->map(function($achievement) {
                $config = \App\Models\UserAchievement::BADGES[$achievement->badge_type];
                return [
                    'badge_type' => $achievement->badge_type,
                    'badge_name' => $config['name'] ?? '',
                    'level' => $achievement->level,
                ];
            });

        // Get new referral bonuses today
        $newReferrals = \App\Models\ReferralBonus::whereHas('referral', function($q) {
            $q->where('referrer_id', $user->id);
        })
            ->whereDate('paid_at', today())
            ->with(['referral.referee'])
            ->get()
            ->map(function($bonus) {
                return [
                    'referrer_name' => $bonus->referral->referee->name ?? 'A friend',
                    'bonus_amount' => (float)$bonus->bonus_amount,
                ];
            });

        return response()->json([
            'account_balance' => (float)$balance,
            'daily_interest' => (float)$dailyInterest,
            'new_achievements' => $newAchievements,
            'new_referrals' => $newReferrals,
        ]);
    }
}
