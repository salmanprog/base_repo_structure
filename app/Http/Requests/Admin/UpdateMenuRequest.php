<?php

namespace App\Http\Requests\Admin;

use App\Models\MenuLocation;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateMenuRequest extends FormRequest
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
            'name' => ['required', 'string', 'max:120'],
            'items_json' => ['nullable', 'string'],
            'locations' => ['nullable', 'array'],
            'locations.*' => ['string', Rule::in(array_keys(MenuLocation::labels()))],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'name.required' => 'Please enter a menu name.',
            'name.max' => 'The menu name may not be longer than 120 characters.',
        ];
    }
}
