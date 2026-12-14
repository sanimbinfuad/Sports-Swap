<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateReportStatusRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'status' => [
                'required',
                'string',
                Rule::in(['under_review', 'resolved', 'dismissed']),
            ],

            'admin_note' => [
                'required',
                'string',
                'min:5',
                'max:1000',
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'status.in' => 'Please select a valid report status.',
            'admin_note.required' => 'An administrative note is required.',
            'admin_note.min' => 'The note must contain at least 5 characters.',
            'admin_note.max' => 'The note cannot exceed 1000 characters.',
        ];
    }
}
