<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class IntegrityVerification extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'original_hash',
        'current_hash',
        'verification_result',
        'verified_at',
        'digital_evidence_id',
        'user_id',
    ];

    protected $casts = [
        'verified_at' => 'datetime',
    ];

    public function evidence(): BelongsTo
    {
        return $this->belongsTo(DigitalEvidence::class, 'digital_evidence_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
