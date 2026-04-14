<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Organization extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'code',
        'subsystem',
        'sector',
        'logo',
        'is_blocked',
        'school_year_start_month',
        'school_year_end_month',
    ];

    public const SUBSYSTEM_FRANCOPHONE = 'francophone';
    public const SUBSYSTEM_ANGLOPHONE = 'anglophone';
    public const SECTOR_PRIMAIRE = 'primaire';
    public const SECTOR_SECONDAIRE = 'secondaire';
    public const SECTOR_LES_DEUX = 'les_deux';

    protected $casts = [
        'is_blocked'               => 'boolean',
        'school_year_start_month'  => 'integer',
        'school_year_end_month'    => 'integer',
    ];

    /** Nombre de mois de l'année scolaire (de start à end, traversant janvier si besoin) */
    public function schoolYearMonthsCount(): int
    {
        $start = $this->school_year_start_month ?? 9;
        $end   = $this->school_year_end_month   ?? 6;
        // Ex: Sept(9) → Juin(6) = 9,10,11,12,1,2,3,4,5,6 = 10 mois
        if ($end >= $start) {
            return $end - $start + 1;
        }
        return (12 - $start + 1) + $end;
    }

    public function users()
    {
        return $this->hasMany(User::class);
    }

    public function classrooms()
    {
        return $this->hasMany(Classroom::class)->with('educationLevel');
    }

    public function educationLevels()
    {
        return $this->hasMany(EducationLevel::class)->orderBy('sort_order');
    }

    public function students()
    {
        return $this->hasMany(Student::class);
    }

    public function getLogoUrlAttribute(): ?string
    {
        if ($this->logo && Storage::disk('public')->exists($this->logo)) {
            return Storage::url($this->logo);
        }
        return null;
    }
}
