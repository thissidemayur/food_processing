<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class StorageInventory extends Model
{
    protected $fillable = [
        'batch_id',
        'storage_zone_id',
        'quantity',
        'unit',
        'packaging_type',
        'stored_at',
        'expiry_date',
        'status',
    ];

    protected $casts = [
        'stored_at' => 'date',
        'expiry_date' => 'date',
        'quantity' => 'decimal:3',
    ];

    public function batch(): BelongsTo
    {
        return $this->belongsTo(Batch::class);
    }

    public function storageZone(): BelongsTo
    {
        return $this->belongsTo(StorageZone::class);
    }
}