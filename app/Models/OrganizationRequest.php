<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OrganizationRequest extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'requested_code',
        'contact_email',
        'contact_phone',
        'subsystem',
        'sector',
        'status',
        'message',
        'reviewed_at',
        'reviewed_by',
        'review_notes',
    ];

    protected $casts = [
        'reviewed_at' => 'datetime',
    ];

    public const STATUS_PENDING = 'pending';
    public const STATUS_APPROVED = 'approved';
    public const STATUS_REJECTED = 'rejected';

    public const SUBSYSTEM_FRANCOPHONE = 'francophone';
    public const SUBSYSTEM_ANGLOPHONE = 'anglophone';

    public const SECTOR_PRIMAIRE = 'primaire';
    public const SECTOR_SECONDAIRE = 'secondaire';
    public const SECTOR_LES_DEUX = 'les_deux';

    public function reviewer()
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }

    public function isPending(): bool
    {
        return $this->status === self::STATUS_PENDING;
    }
}
