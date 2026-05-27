<?php

namespace App\Models;

use App\Enums\ProcessingStage;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProcessingLog extends Model
{
    protected $fillable = [
        'batch_id',
        'operator_id',
        'stage',
        'started_at',
        'completed_at',
        'temperature_celsius',
        'humidity_percent',
        'threshold_breached',
        'status',
        'notes',
    ];

    protected $casts = [
        'stage' => ProcessingStage::class,
        'started_at' => 'datetime',
        'completed_at' => 'datetime',
        'threshold_breached' => 'boolean',
        'temperature_celsius' => 'decimal:2',
        'humidity_percent' => 'decimal:2',
    ];

    public function batch(): BelongsTo
    {
        return $this->belongsTo(Batch::class);
    }

    public function operator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'operator_id');
    }
}