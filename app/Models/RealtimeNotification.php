<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property int $id
 * @property int $user_id
 * @property string $type (achievement, interest, referral, deposit, milestone)
 * @property string $title
 * @property string|null $message
 * @property string|null $action_url
 * @property bool $read
 * @property \Illuminate\Support\Carbon|null $read_at
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\User $user
 * @mixin \Eloquent
 */
class RealtimeNotification extends Model
{
    protected $fillable = [
        'user_id',
        'type',
        'title',
        'message',
        'action_url',
        'read',
        'read_at',
    ];

    protected $casts = [
        'read' => 'boolean',
        'read_at' => 'datetime',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function markAsRead(): void
    {
        if (!$this->read) {
            $this->update([
                'read' => true,
                'read_at' => now(),
            ]);
        }
    }

    public static function createNotification(int $userId, string $type, string $title, ?string $message = null, ?string $actionUrl = null): self
    {
        return self::create([
            'user_id' => $userId,
            'type' => $type,
            'title' => $title,
            'message' => $message,
            'action_url' => $actionUrl,
            'read' => false,
        ]);
    }

    public function getIcon(): string
    {
        return match($this->type) {
            'achievement' => 'fa-trophy',
            'interest' => 'fa-coins',
            'referral' => 'fa-gift',
            'deposit' => 'fa-check-circle',
            'milestone' => 'fa-star',
            default => 'fa-bell',
        };
    }

    public function getColor(): string
    {
        return match($this->type) {
            'achievement' => 'amber',
            'interest' => 'green',
            'referral' => 'purple',
            'deposit' => 'blue',
            'milestone' => 'yellow',
            default => 'gray',
        };
    }
}
