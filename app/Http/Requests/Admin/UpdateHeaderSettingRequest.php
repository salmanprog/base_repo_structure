<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class UpdateHeaderSettingRequest extends FormRequest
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
            'logo' => ['nullable', 'image', 'mimes:jpeg,jpg,png,webp,gif,svg', 'max:5120'],
            'favicon' => ['nullable', 'file', 'mimes:jpeg,jpg,png,webp,gif,svg,ico', 'max:2048'],
            'remove_logo' => ['nullable', 'boolean'],
            'remove_favicon' => ['nullable', 'boolean'],
            'email' => ['nullable', 'email', 'max:255'],
            'phone' => ['nullable', 'string', 'max:30'],
            'address' => ['nullable', 'string', 'max:1000'],
            'social_links' => ['nullable', 'array'],
            'social_links.*.url' => ['nullable', 'string', 'max:500'],
            'social_links.*.existing_icon' => ['nullable', 'string', 'max:500'],
            'social_links.*.remove_icon' => ['nullable', 'boolean'],
            'social_links.*.icon' => ['nullable', 'file', 'mimes:jpeg,jpg,png,webp,gif,svg', 'max:2048'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'logo.image' => 'Please upload a valid logo image.',
            'logo.max' => 'The logo must be 5MB or smaller.',
            'favicon.mimes' => 'Please upload a valid favicon (ICO, PNG, JPG, WEBP, GIF or SVG).',
            'favicon.max' => 'The favicon must be 2MB or smaller.',
            'email.email' => 'Please enter a valid email address.',
            'phone.max' => 'The contact number may not be longer than 30 characters.',
            'address.max' => 'The address may not be longer than 1000 characters.',
        ];
    }
}
