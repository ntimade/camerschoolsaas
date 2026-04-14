<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FeeSetting extends Model
{
    use HasFactory;

    protected $fillable = [
        'organization_id',
        'education_level_id',
        'academic_year',
        'inscription_fee',
        'pension_total',
        'pension_tranches_count',
        'is_active',
    ];

    protected $casts = [
        'inscription_fee'        => 'decimal:2',
        'pension_total'          => 'decimal:2',
        'pension_tranches_count' => 'integer',
        'is_active'              => 'boolean',
    ];

    public function organization()
    {
        return $this->belongsTo(Organization::class);
    }

    public function educationLevel()
    {
        return $this->belongsTo(EducationLevel::class);
    }

    public function tranches()
    {
        return $this->hasMany(PensionTranche::class, 'fee_setting_id')->orderBy('tranche_number');
    }

    /** Montant d'une tranche à partir de son pourcentage */
    public function trancheAmount(PensionTranche $tranche): float
    {
        return round($this->pension_total * $tranche->percentage / 100, 2);
    }
}
