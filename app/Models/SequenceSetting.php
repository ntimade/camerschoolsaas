<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SequenceSetting extends Model
{
    use HasFactory;

    protected $fillable = [
        'organization_id',
        'education_level_id',
        'academic_year',
        'sequences_count',
        'is_active',
    ];

    protected $casts = [
        'is_active'       => 'boolean',
        'sequences_count' => 'integer',
    ];

    public function organization()
    {
        return $this->belongsTo(Organization::class);
    }

    public function educationLevel()
    {
        return $this->belongsTo(EducationLevel::class);
    }

    public function sequences()
    {
        return $this->hasMany(Sequence::class)->orderBy('sequence_number');
    }

    /**
     * Retourne la séquence actuellement ouverte (s'il y en a une).
     */
    public function openSequence()
    {
        return $this->hasOne(Sequence::class)->where('is_open', true);
    }
}
