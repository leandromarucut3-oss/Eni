<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property int $id
 * @property int $user_id
 * @property string $badge_type
 * @property int $level
 * @property int $progress
 * @property bool $unlocked
 * @property \Illuminate\Support\Carbon|null $unlocked_at
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\User $user
 * @mixin \Eloquent
 */
class UserAchievement extends Model
{
    protected $fillable = [
        'user_id',
        'badge_type',
        'level',
        'progress',
        'unlocked',
        'unlocked_at',
    ];

    protected $casts = [
        'unlocked' => 'boolean',
        'unlocked_at' => 'datetime',
    ];

    // Badge types with their progression thresholds
    const BADGES = [
        'fuel_explorer' => [
            'name' => 'Fuel Explorer',
            'description' => 'Invested in fuel franchise packages',
            'icon' => 'fa-gas-pump',
            'color' => 'amber',
            'levels' => [100, 500, 2000, 5000, 10000], // Amount thresholds
        ],
        'investment_master' => [
            'name' => 'Investment Master',
            'description' => 'Created multiple active investments',
            'icon' => 'fa-chart-line',
            'color' => 'blue',
            'levels' => [1, 3, 5, 10, 20], // Count thresholds
        ],
        'referral_champion' => [
            'name' => 'Referral Champion',
            'description' => 'Earned referral bonuses from friends',
            'icon' => 'fa-users',
            'color' => 'purple',
            'levels' => [50, 200, 500, 1000, 5000], // Bonus amount thresholds
        ],
        'interest_collector' => [
            'name' => 'Interest Collector',
            'description' => 'Earned daily interest returns',
            'icon' => 'fa-coins',
            'color' => 'green',
            'levels' => [10, 50, 100, 500, 1000], // Interest amount thresholds
        ],
        'daily_warrior' => [
            'name' => 'Daily Warrior',
            'description' => 'Consecutive days of logins',
            'icon' => 'fa-fire',
            'color' => 'red',
            'levels' => [7, 14, 30, 60, 100], // Day thresholds
        ],
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public static function getOrCreateAchievement(int $userId, string $badgeType): self
    {
        return self::firstOrCreate(
            ['user_id' => $userId, 'badge_type' => $badgeType],
            ['level' => 0, 'progress' => 0, 'unlocked' => false]
        );
    }

    public function updateProgress(int $newProgress): bool
    {
        $badgeConfig = self::BADGES[$this->badge_type] ?? null;
        if (!$badgeConfig) return false;

        $this->progress = $newProgress;
        $oldLevel = $this->level;

        // Check if user qualifies for next level
        foreach ($badgeConfig['levels'] as $levelIndex => $threshold) {
            if ($newProgress >= $threshold && $levelIndex >= $oldLevel) {
                $this->level = $levelIndex + 1;
                $this->unlocked = true;
                $this->unlocked_at = now();
            }
        }

        $this->save();
        return $oldLevel !== $this->level; // Return true if level changed
    }

    public function getBadgeConfig(): ?array
    {
        return self::BADGES[$this->badge_type] ?? null;
    }

    public function getProgressPercentage(): float
    {
        $badgeConfig = $this->getBadgeConfig();
        if (!$badgeConfig || empty($badgeConfig['levels'])) return 0;

        $currentThreshold = $badgeConfig['levels'][$this->level - 1] ?? $badgeConfig['levels'][0];
        $nextThreshold = $badgeConfig['levels'][$this->level] ?? $badgeConfig['levels'][count($badgeConfig['levels']) - 1];

        if ($nextThreshold <= $currentThreshold) return 100;

        return min(100, (($this->progress - $currentThreshold) / ($nextThreshold - $currentThreshold)) * 100);
    }
}
