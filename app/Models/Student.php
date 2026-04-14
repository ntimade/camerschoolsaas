<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Student extends Model
{
    use HasFactory;

    protected $fillable = [
        'organization_id',
        'classroom_id',
        'first_name',
        'last_name',
        'student_code',
        'date_of_birth',
        'gender',
        'photo',
        'place_of_birth',
    ];

    protected $casts = [
        'date_of_birth' => 'date',
    ];

    public function organization()
    {
        return $this->belongsTo(Organization::class);
    }

    public function classroom()
    {
        return $this->belongsTo(Classroom::class);
    }

    public function getFullNameAttribute(): string
    {
        return trim($this->last_name . ' ' . $this->first_name);
    }

    public function getPhotoUrlAttribute(): ?string
    {
        if ($this->photo && Storage::disk('public')->exists($this->photo)) {
            return Storage::url($this->photo);
        }
        return null;
    }

    /**
     * Calcule l'âge à partir de la date de naissance.
     */
    public function getAgeAttribute(): ?int
    {
        if (! $this->date_of_birth) {
            return null;
        }
        return $this->date_of_birth->age;
    }

    public function payments()
    {
        return $this->hasMany(StudentPayment::class)->orderBy('payment_date', 'desc');
    }

    public function grades()
    {
        return $this->hasMany(Grade::class);
    }
}
