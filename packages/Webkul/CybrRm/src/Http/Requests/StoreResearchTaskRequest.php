<?php

namespace Webkul\CybrRm\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreResearchTaskRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'subject_type' => ['nullable', 'required_with:subject_id', Rule::in(config('cybr-rm.subjects'))],
            'subject_id' => ['nullable', 'required_with:subject_type', 'integer', 'min:1'],
            'kind' => ['required', 'string', 'max:100'],
            'reason' => ['required', 'string', 'max:2000'],
            'priority' => ['sometimes', 'integer', 'between:-100,100'],
            'budget' => ['sometimes', 'integer', 'between:1,100'],
            'due_at' => ['sometimes', 'date'],
        ];
    }
}
