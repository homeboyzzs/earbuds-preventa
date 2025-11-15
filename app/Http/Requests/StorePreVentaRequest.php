<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StorePreVentaRequest extends FormRequest
{
public function authorize(): bool
{
    return true; // Permite el acceso a todos
}

public function rules(): array
{
    return [
        'nombre' => 'required|string|max:100',
        'email' => 'required|email|unique:pre_ventas|max:100',
        'telefono' => 'nullable|string|max:20',
    ];
}


public function messages()
{
    return [
        'email.unique' => 'Este correo ya se encuentra registrado en la preventa.',
        'nombre.required' => 'El campo Nombre es obligatorio.',
    ];
}
}
