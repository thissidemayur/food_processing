<?php

namespace App\Actions\RawMaterial;

use App\DTOs\RawMaterialDTO;
use App\Models\RawMaterial;
use Illuminate\Support\Facades\DB;

class CreateRawMaterialAction
{
    public function execute(RawMaterialDTO $dto): RawMaterial
    {
        return DB::transaction(function () use ($dto): RawMaterial {
            return RawMaterial::create([
                'supplier_id' => $dto->supplierId,
                'storage_zone_id' => $dto->storageZoneId,
                'name' => $dto->name,
                'material_type' => $dto->materialType,
                'quantity' => $dto->quantity,
                'unit' => $dto->unit,
                'intake_date' => $dto->intakeDate,
                'quality_grade' => $dto->qualityGrade->value,
                'notes' => $dto->notes,
            ]);
        });
    }
}