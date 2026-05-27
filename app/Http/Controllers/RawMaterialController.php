<?php

namespace App\Http\Controllers\RawMaterial;

use App\DTOs\RawMaterialDTO;
use App\Http\Controllers\Controller;
use App\Http\Requests\RawMaterial\StoreRawMaterialRequest;
use App\Http\Requests\RawMaterial\UpdateRawMaterialRequest;
use App\Models\RawMaterial;
use App\Models\Supplier;
use App\Models\StorageZone;
use App\Services\RawMaterialService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class RawMaterialController extends Controller
{
    public function __construct(
        private readonly RawMaterialService $service
    ) {
    }

    public function index(Request $request): View
    {
        $materials = $this->service->list($request->only([
            'material_type',
            'quality_grade',
            'supplier_id',
        ]));

        $suppliers = Supplier::where('is_active', true)->orderBy('name')->get(['id', 'name']);

        return view('raw-materials.index', compact('materials', 'suppliers'));
    }

    public function create(): View
    {
        $suppliers = Supplier::where('is_active', true)->orderBy('name')->get(['id', 'name']);
        $storageZones = StorageZone::where('is_active', true)->orderBy('name')->get(['id', 'name', 'temperature_zone', 'used_units', 'capacity_units']);

        return view('raw-materials.create', compact('suppliers', 'storageZones'));
    }

    public function store(StoreRawMaterialRequest $request): RedirectResponse
    {
        $material = $this->service->create(
            RawMaterialDTO::fromRequest($request)
        );

        return redirect()
            ->route('raw-materials.show', $material)
            ->with('success', "Raw material '{$material->name}' registered successfully.");
    }

    public function show(RawMaterial $rawMaterial): View
    {
        $rawMaterial->load(['supplier', 'storageZone', 'batches']);

        return view('raw-materials.show', compact('rawMaterial'));
    }

    public function edit(RawMaterial $rawMaterial): View
    {
        $suppliers = Supplier::where('is_active', true)->orderBy('name')->get(['id', 'name']);
        $storageZones = StorageZone::where('is_active', true)->orderBy('name')->get(['id', 'name', 'temperature_zone', 'used_units', 'capacity_units']);

        return view('raw-materials.edit', compact('rawMaterial', 'suppliers', 'storageZones'));
    }

    public function update(UpdateRawMaterialRequest $request, RawMaterial $rawMaterial): RedirectResponse
    {
        $this->service->update(
            $rawMaterial,
            RawMaterialDTO::fromRequest($request)
        );

        return redirect()
            ->route('raw-materials.show', $rawMaterial)
            ->with('success', "Raw material updated successfully.");
    }

    public function destroy(RawMaterial $rawMaterial): RedirectResponse
    {
        $this->gate('raw-materials.delete');

        $this->service->delete($rawMaterial);

        return redirect()
            ->route('raw-materials.index')
            ->with('success', "Raw material deleted.");
    }

    private function gate(string $permission): void
    {
        abort_unless(auth()->user()->can($permission), 403);
    }
}