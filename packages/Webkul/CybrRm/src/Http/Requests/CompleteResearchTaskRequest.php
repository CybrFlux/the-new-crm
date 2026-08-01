<?php

namespace Webkul\CybrRm\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CompleteResearchTaskRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /** @return array<string, mixed> */
    public function rules(): array
    {
        return [
            'outcome' => ['required', 'string', 'max:2000'],
            'session_id' => ['sometimes', 'nullable', 'string', 'max:255'],
        ];
    }
}
