<?php

namespace App\Http\Requests\Site;

use Illuminate\Foundation\Http\FormRequest;

class ContactRequest extends FormRequest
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
            'telephone' => ['nullable', 'string', 'max:30'],
            'entreprise' => ['nullable', 'string', 'max:160'],
            'message' => ['required', 'string', 'max:3000'],
            'website' => ['prohibited'],
        ];
    }

    public function messages(): array
    {
        return [
            'nom.required' => 'Indiquez votre nom.',
            'email.required' => 'Indiquez une adresse e-mail valide.',
            'message.required' => 'Précisez votre besoin.',
        ];
    }
}
