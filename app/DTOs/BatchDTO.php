<?php
namespace App\DTOs;
use Illuminate\Http\Request;
final class BatchDTO
{
    public function __construct(
        public readonly int     $rawMaterialId,
        public readonly float   $quantity,
        public readonly string  $unit,
        public readonly string  $productionDate,
        public readonly ?string $bestBeforeDate,
        public readonly ?string $notes,
    ) {}
    public static function fromRequest(Request $request): self
    {
        return new self(
            rawMaterialId:  $request->integer('raw_material_id'),
            quantity:       $request->float('quantity'),
            unit:           $request->string('unit')->toString(),
            productionDate: $request->string('production_date')->toString(),
            bestBeforeDate: $request->string('best_before_date')->toString() ?: null,
            notes:          $request->string('notes')->toString() ?: null,
        );
    }
}
