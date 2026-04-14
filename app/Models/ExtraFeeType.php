<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ExtraFeeType extends Model
{
    use HasFactory;

    protected $fillable = [
        'organization_id',
        'education_level_id',
        'label',
        'amount',
        'frequency',
        'is_payable_in_parts',
        'is_active',
        'is_optional',
        'sort_order',
    ];

    protected $casts = [
        'amount'              => 'decimal:2',
        'is_payable_in_parts' => 'boolean',
        'is_active'           => 'boolean',
        'is_optional'         => 'boolean',
        'sort_order'          => 'integer',
    ];

    /** Libellé lisible de la fréquence */
    public function frequencyLabel(): string
    {
        return $this->frequency === 'monthly' ? 'Par mois' : 'Toute l\'année';
    }

    public function organization()
    {
        return $this->belongsTo(Organization::class);
    }

    public function educationLevel()
    {
        return $this->belongsTo(EducationLevel::class);
    }

    public function payments()
    {
        return $this->hasMany(StudentPayment::class, 'extra_fee_type_id');
    }

    /** Montant payé par un élève donné */
    public function paidByStudent(int $studentId): float
    {
        return (float) $this->payments()->where('student_id', $studentId)->sum('amount_paid');
    }
}
