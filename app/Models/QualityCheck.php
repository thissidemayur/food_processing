<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class QualityCheck extends Model
{
    protected $fillable = [
        'batch_id',
        'inspector_id',
        'parameters',
        'ph_level',
        'microbial_count',
        'overall_status',
        'remarks',
        'inspected_at',
    ];

    protected $casts = [
        'parameters' => 'array',
        'inspected_at' => 'datetime',
        'ph_level' => 'decimal:2',
    ];

    public function batch(): BelongsTo
    {
        return $this->belongsTo(Batch::class);
    }

    public function inspector(): BelongsTo
    {
        return $this->belongsTo(User::class, 'inspector_id');
    }
}