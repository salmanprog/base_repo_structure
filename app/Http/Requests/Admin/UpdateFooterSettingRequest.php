<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class UpdateFooterSettingRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'footer_logo' => ['nullable', 'image', 'mimes:jpeg,jpg,png,webp,gif,svg', 'max:5120'],
            'remove_footer_logo' => ['nullable', 'boolean'],
            'footer_description' => ['nullable', 'string'],
            'footer_copyright' => ['nullable', 'string', 'max:500'],
            'footer_email' => ['nullable', 'email', 'max:255'],
            'footer_phone' => ['nullable', 'string', 'max:30'],
            'footer_social_links' => ['nullable', 'array'],
            'footer_social_links.*.url' => ['nullable', 'string', 'max:500'],
            'footer_social_links.*.existing_icon' => ['nullable', 'string', 'max:500'],
            'footer_social_links.*.remove_icon' => ['nullable', 'boolean'],
            'footer_social_links.*.icon' => ['nullable', 'file', 'mimes:jpeg,jpg,png,webp,gif,svg', 'max:2048'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'footer_logo.image' => 'Please upload a valid footer logo image.',
            'footer_logo.max' => 'The footer logo must be 5MB or smaller.',
            'footer_email.email' => 'Please enter a valid email address.',
            'footer_phone.max' => 'The contact number may not be longer than 30 characters.',
            'footer_copyright.max' => 'The copyright text may not be longer than 500 characters.',
        ];
    }
}
