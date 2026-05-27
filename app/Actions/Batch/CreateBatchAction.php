<?php

namespace App\Actions\Batch;

use App\DTOs\BatchDTO;
use App\Enums\BatchStatus;
use App\Models\Batch;
use App\ValueObjects\BatchId;
use Illuminate\Support\Facades\DB;

class CreateBatchAction
{
    public function execute(BatchDTO $dto, int $userId): Batch
    {
        return DB::transaction(function () use ($dto, $userId): Batch {
            return Batch::create([
                'raw_material_id' => $dto->rawMaterialId,
                'created_by' => $userId,
                'batch_code' => (string) BatchId::generate(),
                'quantity' => $dto->quantity,
                'unit' => $dto->unit,
                'status' => BatchStatus::Registered->value,
                'production_date' => $dto->productionDate,
                'best_before_date' => $dto->bestBeforeDate,
                'notes' => $dto->notes,
            ]);
        });
    }
}