<?php
namespace App\Http\Requests\Batch;
use App\Enums\BatchStatus;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
class TransitionBatchStatusRequest extends FormRequest
{
    public function authorize(): bool { return $this->user()->can('batches.transition-status'); }
    public function rules(): array
    {
        return [
            'status' => ['required', Rule::enum(BatchStatus::class)],
            'notes'  => ['nullable', 'string', 'max:500'],
        ];
    }
}
