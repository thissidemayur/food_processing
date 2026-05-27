<?php

namespace App\Actions\Batch;

use App\Enums\BatchStatus;
use App\Exceptions\BatchStatusTransitionException;
use App\Models\Batch;
use Illuminate\Support\Facades\DB;

class TransitionBatchStatusAction
{
    public function execute(Batch $batch, BatchStatus $newStatus): Batch
    {
        if (!$batch->canTransitionTo($newStatus)) {
            throw new BatchStatusTransitionException(
                "Cannot transition batch {$batch->batch_code} from {$batch->status->value} to {$newStatus->value}"
            );
        }

        return DB::transaction(function () use ($batch, $newStatus): Batch {
            $batch->update(['status' => $newStatus->value]);
            return $batch->fresh();
        });
    }
}