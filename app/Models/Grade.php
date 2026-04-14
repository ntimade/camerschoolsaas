<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Grade extends Model
{
    use HasFactory;

    protected $table = 'student_grades';

    protected $fillable = [
        'organization_id',
        'sequence_id',
        'student_id',
        'subject_id',
        'classroom_id',
        'note',
        'absent',
        'absence_type',  // null | 'justified' | 'unjustified'
        'comment',
        'entered_by',
    ];

    protected $casts = [
        'note'   => 'float',
        'absent' => 'boolean',
    ];

    // ---- Constantes d'absence ----
    const ABSENCE_JUSTIFIED   = 'justified';   // AJ — exclu de la moyenne
    const ABSENCE_UNJUSTIFIED = 'unjustified'; // ANJ — compte comme 0

    public function organization()
    {
        return $this->belongsTo(Organization::class);
    }

    public function sequence()
    {
        return $this->belongsTo(Sequence::class);
    }

    public function student()
    {
        return $this->belongsTo(Student::class);
    }

    public function subject()
    {
        return $this->belongsTo(Subject::class);
    }

    public function classroom()
    {
        return $this->belongsTo(Classroom::class);
    }

    public function enteredBy()
    {
        return $this->belongsTo(User::class, 'entered_by');
    }

    /**
     * Retourne true si l'élève est absent justifié (exclu de la moyenne).
     */
    public function isJustifiedAbsent(): bool
    {
        return $this->absence_type === self::ABSENCE_JUSTIFIED;
    }

    /**
     * Retourne true si l'élève est absent non justifié (= 0 dans la moyenne).
     */
    public function isUnjustifiedAbsent(): bool
    {
        return $this->absence_type === self::ABSENCE_UNJUSTIFIED;
    }

    /**
     * Note formatée sur 20.
     * - Absent justifié  → null  (exclu)
     * - Absent non just. → 0     (compte dans la moyenne)
     * - Présent          → note ramené sur 20
     */
    public function noteSur20(): ?float
    {
        if ($this->isJustifiedAbsent()) return null;
        if ($this->isUnjustifiedAbsent()) return 0.0;
        if ($this->note === null) return null;
        $max = $this->subject?->note_max ?? 20;
        return $max > 0 ? round($this->note / $max * 20, 2) : null;
    }

    /**
     * Note pondérée = note_sur_20 * coefficient
     */
    public function notesPonderee(): ?float
    {
        $s20 = $this->noteSur20();
        if ($s20 === null) return null;
        return round($s20 * ($this->subject?->coefficient ?? 1), 2);
    }
}
