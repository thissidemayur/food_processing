<?php

namespace App\Services;

use App\Actions\RawMaterial\CreateRawMaterialAction;
use App\Actions\RawMaterial\UpdateRawMaterialAction;
use App\DTOs\RawMaterialDTO;
use App\Models\RawMaterial;
use App\Models\StorageZone;
use Illuminate\Pagination\LengthAwarePaginator;

class RawMaterialService
{
    public function __construct(
        private readonly CreateRawMaterialAction $createAction,
        private readonly UpdateRawMaterialAction $updateAction,
    ) {
    }

    public function list(array $filters = []): LengthAwarePaginator
    {
        return RawMaterial::query()
            ->with(['supplier', 'storageZone'])          // eager load — no N+1
            ->when(
                isset($filters['material_type']),
                fn($q) => $q->where('material_type', $filters['material_type'])
            )
            ->when(
                isset($filters['quality_grade']),
                fn($q) => $q->where('quality_grade', $filters['quality_grade'])
            )
            ->when(
                isset($filters['supplier_id']),
                fn($q) => $q->where('supplier_id', $filters['supplier_id'])
            )
            ->latest('intake_date')
            ->paginate(20)
            ->withQueryString();
    }

    public function create(RawMaterialDTO $dto): RawMaterial
    {
        $material = $this->createAction->execute($dto);

        // Check storage zone capacity after creation
        if ($material->storageZoneId) {
            $this->checkStorageCapacity($material->storage_zone_id);
        }

        return $material;
    }

    public function update(RawMaterial $rawMaterial, RawMaterialDTO $dto): RawMaterial
    {
        return $this->updateAction->execute($rawMaterial, $dto);
    }

    public function delete(RawMaterial $rawMaterial): void
    {
        // Soft delete — data stays, audit trail preserved
        $rawMaterial->delete();
    }

    private function checkStorageCapacity(int $zoneId): void
    {
        $zone = StorageZone::find($zoneId);

        if (!$zone)
            return;

        $usagePercent = ($zone->used_units / $zone->capacity_units) * 100;

        if ($usagePercent >= 90) {
            // We'll wire this to a notification in Phase 5
            // For now, we log it
            logger()->warning("Storage zone {$zone->name} is at {$usagePercent}% capacity.");
        }
    }
}