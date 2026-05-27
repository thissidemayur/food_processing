<?php

namespace App\DTOs;

use App\Enums\QualityGrade;
use Illuminate\Http\Request;

final class RawMaterialDTO
{
    public function __construct(
        public readonly int $supplierId,
        public readonly ?int $storageZoneId,
        public readonly string $name,
        public readonly string $materialType,
        public readonly float $quantity,
        public readonly string $unit,
        public readonly string $intakeDate,
        public readonly QualityGrade $qualityGrade,
        public readonly ?string $notes,
    ) {
    }

    public static function fromRequest(Request $request): self
    {
        return new self(
            supplierId: $request->integer('supplier_id'),
            storageZoneId: $request->integer('storage_zone_id') ?: null,
            name: $request->string('name')->toString(),
            materialType: $request->string('material_type')->toString(),
            quantity: $request->float('quantity'),
            unit: $request->string('unit')->toString(),
            intakeDate: $request->string('intake_date')->toString(),
            qualityGrade: QualityGrade::from($request->string('quality_grade')->toString()),
            notes: $request->string('notes')->toString() ?: null,
        );
    }
}