<?php

namespace App\Http\Requests\Shop\Checkout;

use Illuminate\Foundation\Http\FormRequest;

class StoreRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'nombres' => 'required|string|max:100',
            'email' => 'required|email|max:255',
            'direccion' => 'required|string|max:200',
            'ciudad' => 'required|string|max:100',
            'pais' => 'required|string|max:100',
            'codigo_postal' => 'required|string|max:20',
            'titular_tarjeta' => 'required|string|max:100',
            'numero_tarjeta' => 'required|digits:16',
            'mes_expiracion' => 'required|regex:#^(0[1-9]\|1[0-2])$#',
            'anio_expiracion' => 'required|integer|min:' . now()->year,
            'cvv' => 'required|digits_between:3,4',
            'metodo_pago' => 'nullable|string|max:50',
        ];
    }
}
