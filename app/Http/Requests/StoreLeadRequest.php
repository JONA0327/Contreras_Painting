<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreLeadRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'full_name' => ['required', 'string', 'min:2', 'max:120'],
            'phone' => ['required', 'string', 'min:7', 'max:30'],
            'email' => ['required', 'email:rfc', 'max:150'],
            'zip_code' => ['required', 'string', 'regex:/^\d{5}(-\d{4})?$/'],
            'service_type' => ['required', 'string', 'max:120'],
            'project_details' => ['required', 'string', 'min:10', 'max:3000'],
            'photos' => ['nullable', 'array', 'max:5'],
            'photos.*' => ['file', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'source_page' => ['nullable', 'string', 'max:255'],
            // Honeypot field — must stay empty
            'website_url' => ['nullable', 'max:0'],
        ];
    }

    public function messages(): array
    {
        return [
            'full_name.required' => 'Please enter your full name.',
            'phone.required' => 'Please provide a phone number so we can call or text your estimate.',
            'email.required' => 'Please enter your email address.',
            'zip_code.required' => 'Please enter your 5-digit San Antonio area ZIP code.',
            'zip_code.regex' => 'Please enter a valid 5-digit US ZIP code (e.g. 78258).',
            'service_type.required' => 'Please select the service you need.',
            'project_details.required' => 'Please tell us briefly about your painting project.',
            'project_details.min' => 'Please share a few more details about your project (at least 10 characters).',
            'photos.max' => 'You can upload up to 5 project photos.',
            'photos.*.mimes' => 'Each photo must be a JPG, PNG, or WebP image.',
            'photos.*.max' => 'Each photo must be 5MB or smaller.',
            'website_url.max' => 'Spam submission rejected.',
        ];
    }
}
