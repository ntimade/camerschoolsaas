<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StudentPayment extends Model
{
    use HasFactory;

    protected $fillable = [
        'organization_id',
        'student_id',
        'payment_type',
        'pension_tranche_id',
        'extra_fee_type_id',
        'amount_paid',
        'payment_date',
        'reference',
        'note',
        'recorded_by',
    ];

    protected $casts = [
        'amount_paid'  => 'decimal:2',
        'payment_date' => 'date',
    ];

    public function student()
    {
        return $this->belongsTo(Student::class);
    }

    public function organization()
    {
        return $this->belongsTo(Organization::class);
    }

    public function pensionTranche()
    {
        return $this->belongsTo(PensionTranche::class, 'pension_tranche_id');
    }

    public function extraFeeType()
    {
        return $this->belongsTo(ExtraFeeType::class, 'extra_fee_type_id');
    }

    public function recordedBy()
    {
        return $this->belongsTo(User::class, 'recorded_by');
    }
}
