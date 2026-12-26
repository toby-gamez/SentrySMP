<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DonationGoal extends Model
{
    protected $fillable = ['title', 'target_amount', 'command_text', 'starts_at', 'ends_at', 'reached_at'];

    protected $casts = [
        'target_amount' => 'decimal:2',
        'starts_at'     => 'datetime',
        'ends_at'       => 'datetime',
        'reached_at'    => 'datetime',
    ];

    /** Goals whose time window contains now (at most one, windows cannot overlap). */
    public function scopeRunning($query)
    {
        return $query->where('starts_at', '<=', now())->where('ends_at', '>', now());
    }

    /** upcoming | active | reached | ended */
    public function status(): string
    {
        return match (true) {
            $this->reached_at !== null => 'reached',
            $this->starts_at->isFuture() => 'upcoming',
            $this->ends_at->isPast() => 'ended',
            default => 'active',
        };
    }
}
