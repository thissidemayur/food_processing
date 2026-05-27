<?php

namespace App\Http\Controllers\Batch;

use App\DTOs\BatchDTO;
use App\Enums\BatchStatus;
use App\Exceptions\BatchStatusTransitionException;
use App\Http\Controllers\Controller;
use App\Http\Requests\Batch\StoreBatchRequest;
use App\Http\Requests\Batch\TransitionBatchStatusRequest;
use App\Models\Batch;
use App\Models\RawMaterial;
use App\Services\BatchService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class BatchController extends Controller
{
    public function __construct(
        private readonly BatchService $service
    ) {
    }

    public function index(Request $request): View
    {
        $batches = $this->service->list($request->only(['status', 'raw_material_id']));
        $statuses = BatchStatus::cases();

        return view('batches.index', compact('batches', 'statuses'));
    }

    public function create(): View
    {
        $rawMaterials = RawMaterial::with('supplier')
            ->where('is_active', true)
            ->latest('intake_date')
            ->get(['id', 'name', 'material_type', 'quantity', 'unit', 'supplier_id']);

        return view('batches.create', compact('rawMaterials'));
    }

    public function store(StoreBatchRequest $request): RedirectResponse
    {
        $batch = $this->service->create(
            BatchDTO::fromRequest($request),
            $request->user()->id
        );

        return redirect()
            ->route('batches.show', $batch)
            ->with('success', "Batch {$batch->batch_code} created successfully.");
    }

    public function show(Batch $batch): View
    {
        $batch->load([
            'rawMaterial.supplier',
            'creator',
            'processingLogs.operator',
            'qualityCheck.inspector',
            'storageInventory.storageZone',
            'distributions.distributor',
        ]);

        $allowedTransitions = collect(BatchStatus::cases())
            ->filter(fn($s) => $batch->canTransitionTo($s))
            ->values();

        return view('batches.show', compact('batch', 'allowedTransitions'));
    }

    public function destroy(Batch $batch): RedirectResponse
    {
        abort_unless(auth()->user()->can('batches.delete'), 403);
        abort_unless(
            $batch->status === BatchStatus::Registered,
            422,
            'Only registered batches can be deleted.'
        );

        $this->service->delete($batch);

        return redirect()
            ->route('batches.index')
            ->with('success', "Batch {$batch->batch_code} deleted.");
    }

    public function transition(TransitionBatchStatusRequest $request, Batch $batch): RedirectResponse
    {
        try {
            $newStatus = BatchStatus::from($request->validated('status'));
            $this->service->transition($batch, $newStatus);

            return redirect()
                ->route('batches.show', $batch)
                ->with('success', "Batch status updated to {$newStatus->label()}.");

        } catch (BatchStatusTransitionException $e) {
            return redirect()
                ->back()
                ->with('error', $e->getMessage());
        }
    }
}