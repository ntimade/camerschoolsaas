<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StudentPromotion extends Model
{
    use HasFactory;

    protected $fillable = [
        'organization_id',
        'student_id',
        'sequence_setting_id',
        'academic_year',
        'avg_trim1',
        'avg_trim2',
        'avg_trim3',
        'avg_annual',
        'decision',
        'note',
        'is_transferred',
        'new_classroom_id',
    ];

    protected $casts = [
        'avg_trim1'      => 'float',
        'avg_trim2'      => 'float',
        'avg_trim3'      => 'float',
        'avg_annual'     => 'float',
        'is_transferred' => 'boolean',
    ];

    public function student()
    {
        return $this->belongsTo(Student::class);
    }

    public function sequenceSetting()
    {
        return $this->belongsTo(SequenceSetting::class);
    }

    public function newClassroom()
    {
        return $this->belongsTo(Classroom::class, 'new_classroom_id');
    }

    public function decisionLabel(): string
    {
        return match ($this->decision) {
            'admis'      => 'Admis',
            'redoublant' => 'Redoublant',
            'exclus'     => 'Exclu',
            default      => 'En attente',
        };
    }
}
