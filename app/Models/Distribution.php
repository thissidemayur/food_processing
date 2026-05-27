<?php

namespace App\Models;

use App\Enums\DistributionStatus;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Distribution extends Model
{
    protected $fillable = [
        'batch_id',
        'distributor_id',
        'assigned_by',
        'destination',
        'vehicle_details',
        'scheduled_dispatch_date',
        'dispatched_at',
        'delivered_at',
        'status',
        'notes',
    ];

    protected $casts = [
        'status' => DistributionStatus::class,
        'scheduled_dispatch_date' => 'date',
        'dispatched_at' => 'datetime',
        'delivered_at' => 'datetime',
    ];

    public function batch(): BelongsTo
    {
        return $this->belongsTo(Batch::class);
    }

    public function distributor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'distributor_id');
    }

    public function assignedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assigned_by');
    }
}