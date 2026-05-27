<?php

namespace App\Http\Requests\RawMaterial;

use App\Enums\QualityGrade;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateRawMaterialRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('raw-materials.edit');
    }

    public function rules(): array
    {
        return [
            'supplier_id' => ['required', 'integer', Rule::exists('suppliers', 'id')],
            'storage_zone_id' => ['nullable', 'integer', Rule::exists('storage_zones', 'id')],
            'name' => ['required', 'string', 'max:255'],
            'material_type' => ['required', 'string', 'max:100'],
            'quantity' => ['required', 'numeric', 'min:0.001', 'max:999999.999'],
            'unit' => ['required', 'string', Rule::in(['kg', 'g', 'litre', 'ml', 'unit'])],
            'intake_date' => ['required', 'date', 'before_or_equal:today'],
            'quality_grade' => ['required', Rule::enum(QualityGrade::class)],
            'notes' => ['nullable', 'string', 'max:1000'],
        ];
    }
}