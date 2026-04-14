<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Plan extends Model
{
    use HasFactory;

    protected $fillable = [
        'name', 'slug', 'description', 'features',
        'price_monthly', 'price_quarterly', 'price_semiannual', 'price_yearly',
        'discount_quarterly', 'discount_semiannual', 'discount_yearly',
        'is_active', 'is_featured', 'badge_label', 'sort_order',
        'max_students', 'max_classrooms', 'max_users',
    ];

    protected $casts = [
        'is_active'        => 'boolean',
        'is_featured'      => 'boolean',
        'price_monthly'    => 'integer',
        'price_quarterly'  => 'integer',
        'price_semiannual' => 'integer',
        'price_yearly'     => 'integer',
        'features'         => 'array',
        'max_students'     => 'integer',
        'max_classrooms'   => 'integer',
        'max_users'        => 'integer',
    ];

    /** Libellés des périodes de facturation */
    public const BILLING_PERIODS = [
        'monthly'    => 'Mensuel',
        'quarterly'  => 'Trimestriel',
        'semiannual' => 'Semestriel',
        'yearly'     => 'Annuel',
    ];

    /** Prix pour une période donnée */
    public function priceFor(string $period): int
    {
        return match ($period) {
            'quarterly'  => $this->price_quarterly  ?? ($this->price_monthly * 3),
            'semiannual' => $this->price_semiannual ?? ($this->price_monthly * 6),
            'yearly'     => $this->price_yearly     ?? ($this->price_monthly * 12),
            default      => $this->price_monthly,
        };
    }

    /** Nombre de mois couverts par la période */
    public static function monthsFor(string $period): int
    {
        return match ($period) {
            'quarterly'  => 3,
            'semiannual' => 6,
            'yearly'     => 12,
            default      => 1,
        };
    }

    /** Remise affichée (ex: "10 %") pour une période */
    public function discountFor(string $period): ?string
    {
        return match ($period) {
            'quarterly'  => $this->discount_quarterly,
            'semiannual' => $this->discount_semiannual,
            'yearly'     => $this->discount_yearly,
            default      => null,
        };
    }

    public function subscriptions()
    {
        return $this->hasMany(Subscription::class);
    }
}
