<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EducationLevel extends Model
{
    use HasFactory;

    protected $fillable = [
        'organization_id',
        'name',
        'sort_order',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public function organization()
    {
        return $this->belongsTo(Organization::class);
    }

    public function classrooms()
    {
        return $this->hasMany(Classroom::class);
    }

    public function subjects()
    {
        return $this->hasMany(Subject::class)->orderBy('sort_order')->orderBy('name');
    }

    public function feeSettings()
    {
        return $this->hasMany(FeeSetting::class)->orderBy('academic_year', 'desc');
    }

    public function sequenceSettings()
    {
        return $this->hasMany(SequenceSetting::class)->orderBy('academic_year', 'desc');
    }
}
