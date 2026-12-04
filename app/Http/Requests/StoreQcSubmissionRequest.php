<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreQcSubmissionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:255'],
            'division' => ['required', 'string', 'max:255'],
            'asset_url' => ['nullable', 'url', 'max:255'],
            'attachment' => ['nullable', 'file', 'max:10240'],
            'deadline' => ['required', 'date'],
            'notes' => ['nullable', 'string'],
        ];
    }
}
