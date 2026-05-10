<?php

namespace App\Http\Requests\Admin\Plataforma;

use Illuminate\Foundation\Http\FormRequest;

class StorePlataformaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'nombre' => 'required|string|max:255',
            'slug' => 'required|string|max:255|unique:plataformas,slug',
            'abreviatura' => 'required|string|max:50',
            'logo' => 'nullable|string|max:255',
            'activo' => 'boolean',
        ];
    }
}
