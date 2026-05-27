<?php
namespace App\Http\Requests\Batch;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
class StoreBatchRequest extends FormRequest
{
    public function authorize(): bool { return $this->user()->can('batches.create'); }
    public function rules(): array
    {
        return [
            'raw_material_id'  => ['required', 'integer', Rule::exists('raw_materials', 'id')],
            'quantity'         => ['required', 'numeric', 'min:0.001'],
            'unit'             => ['required', Rule::in(['kg', 'g', 'litre', 'ml', 'unit'])],
            'production_date'  => ['required', 'date', 'before_or_equal:today'],
            'best_before_date' => ['nullable', 'date', 'after:production_date'],
            'notes'            => ['nullable', 'string', 'max:1000'],
        ];
    }
}
