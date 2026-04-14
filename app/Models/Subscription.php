<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Subscription extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id', 'plan_id', 'status', 'billing_period',
        'amount_paid', 'starts_at', 'ends_at', 'renews_at',
        'cancelled_at', 'cancel_reason',
    ];

    protected $casts = [
        'starts_at'    => 'datetime',
        'ends_at'      => 'datetime',
        'renews_at'    => 'datetime',
        'cancelled_at' => 'datetime',
        'amount_paid'  => 'integer',
    ];

    public const STATUS_ACTIVE    = 'active';
    public const STATUS_TRIALING  = 'trialing';
    public const STATUS_CANCELLED = 'cancelled';
    public const STATUS_EXPIRED   = 'expired';

    public function isActive(): bool
    {
        return in_array($this->status, [self::STATUS_ACTIVE, self::STATUS_TRIALING]);
    }

    public function billingPeriodLabel(): string
    {
        return Plan::BILLING_PERIODS[$this->billing_period] ?? $this->billing_period;
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function plan()
    {
        return $this->belongsTo(Plan::class);
    }
}
