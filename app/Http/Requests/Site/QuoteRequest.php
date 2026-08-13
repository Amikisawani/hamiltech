<?php

namespace App\Http\Requests\Site;

use Illuminate\Foundation\Http\FormRequest;

class QuoteRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'nom' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email:rfc', 'max:255'],
            'telephone' => ['required', 'string', 'max:30'],
            'entreprise' => ['nullable', 'string', 'max:160'],
            'service' => ['required', 'string', 'max:120'],
            'project_type' => ['nullable', 'string', 'max:120'],
            'budget' => ['nullable', 'string', 'max:80'],
            'message' => ['required', 'string', 'max:4000'],
            'website' => ['prohibited'],
        ];
    }
}
