<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class UpdateCourtRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() ?? false;
    }

    public function rules(): array
    {
        return [
            'court_type_id' => ['required', 'integer', 'exists:court_types,id'],
            'name' => ['required', 'string', 'max:120'],
            'description' => ['required', 'string', 'max:2000'],
            'surface_type' => ['nullable', 'string', 'max:100'],
            'capacity' => ['nullable', 'string', 'max:60'],
            'facilities_text' => ['nullable', 'string', 'max:1000'],
            'base_price' => ['required', 'integer', 'min:10000', 'max:10000000'],
            'status' => ['required', 'in:active,inactive'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:3072'],
        ];
    }
}
