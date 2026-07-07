<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LoyaltyPoint extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'points',
        'total_spent',
        'tier',
    ];

    protected $casts = [
        'points' => 'integer',
        'total_spent' => 'decimal:2',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function addPoints($points)
    {
        $this->increment('points', $points);
        $this->updateTier();
    }

    public function deductPoints($points)
    {
        $this->decrement('points', $points);
        $this->updateTier();
    }

    public function updateTier()
    {
        $tier = 'bronze';
        
        if ($this->points >= 1000) {
            $tier = 'platinum';
        } elseif ($this->points >= 500) {
            $tier = 'gold';
        } elseif ($this->points >= 200) {
            $tier = 'silver';
        }
        
        $this->update(['tier' => $tier]);
    }

    public function getTierBadgeColor()
    {
        return match($this->tier) {
            'bronze' => 'bg-amber-600',
            'silver' => 'bg-gray-400',
            'gold' => 'bg-yellow-500',
            'platinum' => 'bg-purple-600',
            default => 'bg-gray-500',
        };
    }
}