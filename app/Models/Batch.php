<?php

namespace App\Models;

use App\Enums\BatchStatus;
use App\ValueObjects\BatchId;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;

class Batch extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'raw_material_id',
        'created_by',
        'batch_code',
        'quantity',
        'unit',
        'status',
        'production_date',
        'best_before_date',
        'notes',
    ];

    protected $casts = [
        'status' => BatchStatus::class,
        'production_date' => 'date',
        'best_before_date' => 'date',
        'quantity' => 'decimal:3',
    ];

    // ─── Relationships ───────────────────────────────────────────

    public function rawMaterial(): BelongsTo
    {
        return $this->belongsTo(RawMaterial::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function processingLogs(): HasMany
    {
        return $this->hasMany(ProcessingLog::class)->orderBy('started_at');
    }

    public function nutritionalLogs(): HasMany
    {
        return $this->hasMany(NutritionalLog::class);
    }

    public function qualityCheck(): HasOne
    {
        return $this->hasOne(QualityCheck::class)->latestOfMany();
    }

    public function storageInventory(): HasOne
    {
        return $this->hasOne(StorageInventory::class);
    }

    public function distributions(): HasMany
    {
        return $this->hasMany(Distribution::class);
    }

    // ─── Domain Methods ──────────────────────────────────────────

    public function canTransitionTo(BatchStatus $status): bool
    {
        return $this->status->canTransitionTo($status);
    }

    public function isExpired(): bool
    {
        return $this->best_before_date?->isPast() ?? false;
    }

    public function isQCApproved(): bool
    {
        return $this->status === BatchStatus::QCApproved;
    }

    // ─── Scopes ──────────────────────────────────────────────────

    public function scopeWithStatus($query, BatchStatus $status)
    {
        return $query->where('status', $status->value);
    }

    public function scopeExpiringSoon($query, int $days = 7)
    {
        return $query->whereBetween('best_before_date', [
            now(),
            now()->addDays($days),
        ]);
    }

    public function scopeActive($query)
    {
        return $query->whereNotIn('status', [
            BatchStatus::QCRejected->value,
            BatchStatus::Delivered->value,
        ]);
    }
}