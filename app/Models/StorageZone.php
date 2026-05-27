<?php

namespace App\Models;

use App\Enums\TemperatureZone;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class StorageZone extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'location',
        'temperature_zone',
        'capacity_units',
        'used_units',
        'min_temperature',
        'max_temperature',
        'is_active',
    ];

    protected $casts = [
        'temperature_zone' => TemperatureZone::class,
        'is_active' => 'boolean',
    ];

    public function rawMaterials(): HasMany
    {
        return $this->hasMany(RawMaterial::class);
    }

    public function usagePercent(): float
    {
        if ($this->capacity_units === 0)
            return 0;
        return round(($this->used_units / $this->capacity_units) * 100, 2);
    }

    public function isNearCapacity(): bool
    {
        return $this->usagePercent() >= 90;
    }
}