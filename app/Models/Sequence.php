<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Sequence extends Model
{
    use HasFactory;

    protected $fillable = [
        'organization_id',
        'sequence_setting_id',
        'sequence_number',
        'trimestre',
        'label',
        'start_date',
        'end_date',
        'is_open',
        'opened_at',
        'closed_at',
    ];

    protected $casts = [
        'is_open'         => 'boolean',
        'trimestre'       => 'integer',
        'sequence_number' => 'integer',
        'start_date'      => 'date',
        'end_date'        => 'date',
        'opened_at'       => 'datetime',
        'closed_at'       => 'datetime',
    ];

    public function organization()
    {
        return $this->belongsTo(Organization::class);
    }

    public function sequenceSetting()
    {
        return $this->belongsTo(SequenceSetting::class);
    }

    /**
     * Vérifie si la séquence est en retard (date de fin dépassée et non fermée).
     */
    public function isLate(): bool
    {
        return $this->end_date && $this->end_date->isPast() && $this->is_open;
    }

    public function grades()
    {
        return $this->hasMany(Grade::class);
    }

    /**
     * Statut lisible.
     */
    public function statusLabel(): string
    {
        if ($this->is_open) {
            return 'Ouverte';
        }
        if ($this->closed_at) {
            return 'Terminée';
        }
        return 'En attente';
    }
}
