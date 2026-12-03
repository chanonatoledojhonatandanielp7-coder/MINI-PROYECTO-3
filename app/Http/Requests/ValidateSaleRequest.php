<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ValidateSaleRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    public function rules(): array
    {
        return [
            'status' => ['required', 'in:validada,rechazada'],
            'notes' => ['nullable', 'string', 'max:500', 'required_if:status,rechazada'],
        ];
    }

    public function messages(): array
    {
        return [
            'status.required' => 'Debes indicar si la venta es validada o rechazada.',
            'status.in' => 'El estado de validación no es válido.',
            'notes.required_if' => 'Debes escribir el motivo cuando rechazas una venta.',
            'notes.max' => 'Las observaciones no pueden superar los 500 caracteres.',
        ];
    }
}