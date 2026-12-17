<?php

namespace App\Http\Requests\Admin;

use App\Models\Media;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateMediaRequest extends FormRequest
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
            'image' => ['nullable', 'image', 'max:5120'],
            'status' => ['required', Rule::in(Media::statuses())],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'title.required' => 'Please enter a title for this media item.',
            'title.max' => 'The title may not be longer than 255 characters.',
            'image.image' => 'Please upload a valid image file (JPG, PNG, GIF, or WebP).',
            'image.max' => 'The image must be 5MB or smaller.',
            'status.required' => 'Please select a status.',
            'status.in' => 'Please select a valid status (active or inactive).',
        ];
    }
}
