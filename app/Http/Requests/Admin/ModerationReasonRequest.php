<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class ModerationReasonRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'reason' => ['required', 'string', 'min:5', 'max:500'],
            'report_id' => ['nullable', 'integer', 'exists:user_reports,id'],
        ];
    }

    public function messages(): array
    {
        return [
            'reason.required' => 'A moderation reason is required.',
            'reason.min' => 'The reason must contain at least 5 characters.',
            'reason.max' => 'The reason cannot exceed 500 characters.',
        ];
    }
}
