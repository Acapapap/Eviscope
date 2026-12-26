<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class InvestigationReport extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'report_name',
        'report_path',
        'generated_at',
        'investigation_case_id',
        'user_id',
        'investigation_summary',
        'investigation_objective',
        'methodology',
        'analysis_discussion',
        'conclusion',
        'recommendations',
        'status',
    ];

    protected $casts = ['generated_at' => 'datetime'];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
