<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ReviewQcSubmissionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $rule = 'nullable';

        if ($this->routeIs('qc-submissions.revision')) {
            $rule = 'required';
        }

        return [
            'feedback' => [$rule, 'string'],
        ];
    }
}
