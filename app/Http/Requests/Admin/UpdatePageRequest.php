<?php

namespace App\Http\Requests\Admin;

use App\Models\Page;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdatePageRequest extends FormRequest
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
            'title' => ['required', 'string', 'max:255'],
            'template' => ['required', Rule::in(Page::templates())],
            'image' => ['nullable', 'image', 'max:5120'],
            'description' => ['nullable', 'string'],
            'seo_title' => ['nullable', 'string', 'max:255'],
            'seo_description' => ['nullable', 'string', 'max:500'],
            'status' => ['required', Rule::in(Page::statuses())],
            'custom_fields' => ['nullable', 'array'],
            'custom_fields.*.key' => ['nullable', 'string', 'max:100', 'regex:/^[a-z0-9_]+$/'],
            'custom_fields.*.value' => ['nullable', 'string'],
            'custom_fields.*.type' => ['nullable', 'string', 'in:text,textarea,number,url,image'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'title.required' => 'Please enter a title for this page.',
            'title.max' => 'The title may not be longer than 255 characters.',
            'template.required' => 'Please select a page template.',
            'template.in' => 'Please select a valid page template.',
            'image.image' => 'Please upload a valid image file (JPG, PNG, GIF, or WebP).',
            'image.max' => 'The image must be 5MB or smaller.',
            'seo_title.max' => 'The SEO title may not be longer than 255 characters.',
            'seo_description.max' => 'The SEO description may not be longer than 500 characters.',
            'status.required' => 'Please select a status.',
            'status.in' => 'Please select a valid status (draft or published).',
            'custom_fields.*.key.regex' => 'Custom field keys may only use lowercase letters, numbers, and underscores.',
        ];
    }
}
