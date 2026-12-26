<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class InvestigationFinding extends Model
{
    protected $fillable = [
        'finding_title',
        'finding_description',
        'recorded_at',
        'investigation_case_id',
        'digital_evidence_id',
        'user_id',
    ];

    protected $casts = [
        'recorded_at' => 'datetime',
    ];

    public function case(): BelongsTo
    {
        return $this->belongsTo(InvestigationCase::class, 'investigation_case_id');
    }

    public function evidence(): BelongsTo
    {
        return $this->belongsTo(DigitalEvidence::class, 'digital_evidence_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
