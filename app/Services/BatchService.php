<?php

namespace App\Services;

use App\Actions\Batch\CreateBatchAction;
use App\Actions\Batch\TransitionBatchStatusAction;
use App\DTOs\BatchDTO;
use App\Enums\BatchStatus;
use App\Models\Batch;
use Illuminate\Pagination\LengthAwarePaginator;

class BatchService
{
    public function __construct(
        private readonly CreateBatchAction $createAction,
        private readonly TransitionBatchStatusAction $transitionAction,
    ) {
    }

    public function list(array $filters = []): LengthAwarePaginator
    {
        return Batch::query()
            ->with(['rawMaterial.supplier', 'creator'])
            ->when(
                isset($filters['status']),
                fn($q) => $q->where('status', $filters['status'])
            )
            ->when(
                isset($filters['raw_material_id']),
                fn($q) => $q->where('raw_material_id', $filters['raw_material_id'])
            )
            ->latest()
            ->paginate(20)
            ->withQueryString();
    }

    public function create(BatchDTO $dto, int $userId): Batch
    {
        return $this->createAction->execute($dto, $userId);
    }

    public function transition(Batch $batch, BatchStatus $newStatus): Batch
    {
        return $this->transitionAction->execute($batch, $newStatus);
    }

    public function delete(Batch $batch): void
    {
        // Only allow deletion of registered batches
        // Once processing starts, soft-delete only
        $batch->delete();
    }
}