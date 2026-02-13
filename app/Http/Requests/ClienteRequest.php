<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Validation\Rule;

class ClienteRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $clienteId = $this->route('cliente') ?? $this->route('id');

        return [
            'nombres' => 'required|string|max:150',
            'apellidos' => 'required|string|max:150',
            'dni' => [
                'required',
                'string',
                'max:15',
                Rule::unique('clientes', 'dni')->ignore($clienteId)
            ],
            'telefono' => 'nullable|string|max:20',
            'email' => 'nullable|string|email|max:150',
            'direccion' => 'nullable|string',
            'estado' => 'boolean',
            'mascotas' => 'nullable|array',
            'mascotas.*.id' => 'nullable|integer|exists:mascotas,id',
            'mascotas.*.nombre' => 'required_with:mascotas|string|max:120',
            'mascotas.*.especie' => 'nullable|string|max:80',
            'mascotas.*.raza' => 'nullable|string|max:120',
            'mascotas.*.edad' => 'nullable|integer',
            'mascotas.*.peso' => 'nullable|numeric|min:0|max:999.99',
            'mascotas.*.sexo' => 'nullable|string|max:10'
        ];
    }

    public function messages(): array
    {
        return [
            'nombres.required' => 'El nombre es obligatorio',
            'apellidos.required' => 'Los apellidos son obligatorios',
            'dni.required' => 'El DNI es obligatorio',
            'dni.unique' => 'El DNI ya está registrado',
            'mascotas.*.nombre.required_with' => 'El nombre de la mascota es obligatorio',
            'email.email' => 'El email no es válido'
        ];
    }

    protected function failedValidation(Validator $validator)
    {
        throw new HttpResponseException(
            response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422)
        );
    }
}
