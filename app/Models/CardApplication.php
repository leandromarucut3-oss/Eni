<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CardApplication extends Model
{
    protected $fillable = [
        'user_id',
        'status',
        'admin_notes',
        'processed_at',
        'processed_by'
    ];

    protected $casts = [
        'processed_at' => 'datetime'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function processedBy()
    {
        return $this->belongsTo(User::class, 'processed_by');
    }
}
