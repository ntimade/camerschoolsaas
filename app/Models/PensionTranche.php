<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PensionTranche extends Model
{
    use HasFactory;

    protected $fillable = [
        'fee_setting_id',
        'tranche_number',
        'label',
        'percentage',
        'due_date',
    ];

    protected $casts = [
        'percentage'     => 'decimal:2',
        'tranche_number' => 'integer',
        'due_date'       => 'date',
    ];

    public function feeSetting()
    {
        return $this->belongsTo(FeeSetting::class);
    }

    public function payments()
    {
        return $this->hasMany(StudentPayment::class, 'pension_tranche_id');
    }

    /** Montant dû pour cette tranche */
    public function getAmountDueAttribute(): float
    {
        return round($this->feeSetting->pension_total * $this->percentage / 100, 2);
    }

    /** Montant versé par un élève donné */
    public function paidByStudent(int $studentId): float
    {
        return (float) $this->payments()->where('student_id', $studentId)->sum('amount_paid');
    }
}
