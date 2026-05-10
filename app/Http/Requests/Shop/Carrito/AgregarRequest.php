<?php

namespace App\Http\Requests\Shop\Carrito;

use Illuminate\Foundation\Http\FormRequest;

class AgregarRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'videojuego_id' => 'required|exists:videojuegos,id',
            'cantidad' => 'nullable|integer|min:1',
        ];
    }
}
