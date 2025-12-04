<?php

namespace App\Services;

use App\Models\User;
use App\Models\UserAchievement;
use Illuminate\Support\Facades\Cache;

class AchievementService
{
    public function updateAchievements(User $user): array
    {
        $newAchievements = [];

        // Fuel Explorer - based on fuel franchise investments
        $fuelInvestmentTotal = $user->investments()
            ->whereHas('investmentPackage', function($q) {
                $q->where('name', 'like', '%fuel%')
                  ->orWhere('name', 'like', '%franchise%');
            })
            ->sum('amount');

        if ($fuelTotal = $this->updateAchievement($user, 'fuel_explorer', (int)$fuelInvestmentTotal)) {
            $newAchievements[] = $fuelTotal;
        }

        // Investment Master - based on active investment count
        $activeCount = $user->investments()->where('active', true)->count();
        if ($investment = $this->updateAchievement($user, 'investment_master', $activeCount)) {
            $newAchievements[] = $investment;
        }

        // Referral Champion - based on total referral bonuses
        $referralTotal = (int)$user->totalReferralBonuses();
        if ($referral = $this->updateAchievement($user, 'referral_champion', $referralTotal)) {
            $newAchievements[] = $referral;
        }

        // Interest Collector - based on total interest earned
        $interestTotal = (int)$user->totalInterestEarned();
        if ($interest = $this->updateAchievement($user, 'interest_collector', $interestTotal)) {
            $newAchievements[] = $interest;
        }

        // Daily Warrior - based on login streak
        $streak = $this->getLoginStreak($user);
        if ($warrior = $this->updateAchievement($user, 'daily_warrior', $streak)) {
            $newAchievements[] = $warrior;
        }

        // Broadcast new achievements
        foreach ($newAchievements as $achievement) {
            \Log::info('Achievement unlocked', [
                'user_id' => $user->id,
                'badge_type' => $achievement->badge_type,
                'level' => $achievement->level,
            ]);
        }

        return $newAchievements;
    }

    private function updateAchievement(User $user, string $badgeType, int $progress): ?UserAchievement
    {
        $achievement = UserAchievement::getOrCreateAchievement($user->id, $badgeType);
        $oldLevel = $achievement->level;

        $achievement->updateProgress($progress);

        // Return achievement if level increased
        if ($achievement->level > $oldLevel) {
            return $achievement;
        }

        return null;
    }

    private function getLoginStreak(User $user): int
    {
        $streak = 0;
        $currentDate = now()->startOfDay();

        for ($i = 0; $i < 365; $i++) {
            $attendance = $user->dailyAttendance()
                ->whereDate('created_at', $currentDate)
                ->exists();

            if ($attendance) {
                $streak++;
                $currentDate->subDay();
            } else {
                break;
            }
        }

        return $streak;
    }

    public function getUserAchievements(User $user): array
    {
        return Cache::remember("user_achievements_{$user->id}", 3600, function () use ($user) {
            return $user->achievements()
                ->orderBy('unlocked', 'desc')
                ->orderBy('level', 'desc')
                ->get()
                ->toArray();
        });
    }

    public function clearAchievementCache(int $userId): void
    {
        Cache::forget("user_achievements_{$userId}");
    }
}
