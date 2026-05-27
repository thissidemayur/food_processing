<?php

namespace App\Models;

use App\Enums\QualityGrade;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class RawMaterial extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'supplier_id',
        'storage_zone_id',
        'name',
        'material_type',
        'quantity',
        'unit',
        'intake_date',
        'quality_grade',
        'notes',
        'is_active',
    ];

    protected $casts = [
        'quality_grade' => QualityGrade::class,
        'intake_date' => 'date',
        'quantity' => 'decimal:3',
        'is_active' => 'boolean',
    ];

    // ─── Relationships ───────────────────────────────────────────

    public function supplier(): BelongsTo
    {
        return $this->belongsTo(Supplier::class);
    }

    public function storageZone(): BelongsTo
    {
        return $this->belongsTo(StorageZone::class);
    }

    public function batches(): HasMany
    {
        return $this->hasMany(Batch::class);
    }

    // ─── Scopes ──────────────────────────────────────────────────

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeByGrade($query, QualityGrade $grade)
    {
        return $query->where('quality_grade', $grade->value);
    }
}