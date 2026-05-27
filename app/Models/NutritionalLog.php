<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class NutritionalLog extends Model
{
    protected $fillable = [
        'batch_id',
        'recorded_by',
        'nutrient_type',
        'pre_processing_value',
        'post_processing_value',
        'unit',
        'retention_percent',
    ];

    protected $casts = [
        'pre_processing_value' => 'decimal:4',
        'post_processing_value' => 'decimal:4',
        'retention_percent' => 'decimal:2',
    ];

    public function batch(): BelongsTo
    {
        return $this->belongsTo(Batch::class);
    }

    public function recorder(): BelongsTo
    {
        return $this->belongsTo(User::class, 'recorded_by');
    }
}