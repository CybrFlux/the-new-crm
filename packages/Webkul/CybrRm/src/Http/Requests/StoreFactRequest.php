<?php

namespace Webkul\CybrRm\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreFactRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /** @return array<string, mixed> */
    public function rules(): array
    {
        return [
            'subject_type' => ['required', Rule::in(config('cybr-rm.subjects'))],
            'subject_id' => ['required', 'integer', 'min:1'],
            'field' => ['required', 'string', 'max:100'],
            'value' => ['present'],
            'method' => ['required', 'string', 'max:100'],
            'source_url' => ['sometimes', 'nullable', 'url', 'max:2048'],
            'session_id' => ['sometimes', 'nullable', 'string', 'max:255'],
            'research_task_id' => ['sometimes', 'nullable', 'integer', 'exists:cybr_rm_research_tasks,id'],
            'observed_at' => ['sometimes', 'date'],
            'evidence' => ['required', 'array', 'min:1', 'max:20'],
            'evidence.*.kind' => ['required', Rule::in(array_keys(config('cybr-rm-evidence.kinds')))],
            'evidence.*.detail' => ['required', 'string', 'max:2000'],
            'evidence.*.source_url' => ['sometimes', 'nullable', 'url', 'max:2048'],
            'evidence.*.metadata' => ['sometimes', 'nullable', 'array'],
            'evidence.*.observed_at' => ['sometimes', 'date'],
        ];
    }
}
