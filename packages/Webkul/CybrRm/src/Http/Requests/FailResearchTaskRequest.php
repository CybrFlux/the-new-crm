<?php

namespace Webkul\CybrRm\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class FailResearchTaskRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /** @return array<string, mixed> */
    public function rules(): array
    {
        return [
            'error' => ['required', 'string', 'max:2000'],
            'retry' => ['sometimes', 'boolean'],
            'session_id' => ['sometimes', 'nullable', 'string', 'max:255'],
        ];
    }
}
