<?php

namespace App\Http\Requests\Admin\Plataforma;

use Illuminate\Foundation\Http\FormRequest;

class UpdatePlataformaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $plataformaId = $this->route('plataforma')?->id ?? $this->route('plataforma');

        return [
            'nombre' => 'required|string|max:255',
            'slug' => 'required|string|max:255|unique:plataformas,slug,' . $plataformaId,
            'abreviatura' => 'required|string|max:50',
            'logo' => 'nullable|string|max:255',
            'activo' => 'boolean',
        ];
    }
}
