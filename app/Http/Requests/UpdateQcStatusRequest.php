<?php

namespace App\Http\Requests;

use App\Enums\QcStatus;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateQcStatusRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'status' => ['required', Rule::enum(QcStatus::class)],
            'feedback' => ['nullable', 'string', 'required_if:status,needs_revision'],
        ];
    }

    public function messages(): array
    {
        return [
            'feedback.required_if' => 'Please write a comment when asking for a revision.',
        ];
    }
}
