<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreSaleRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    public function rules(): array
    {
        return [
            'items' => ['required', 'array', 'min:1'],
            'items.*.product_id' => ['required', 'integer', 'exists:products,id'],
            'items.*.quantity' => ['required', 'integer', 'min:1'],
            'payment_reference' => ['nullable', 'string', 'max:120'],
            'receipt' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:4096'],
        ];
    }

    public function messages(): array
    {
        return [
            'items.required' => 'Debes seleccionar al menos un producto para realizar la compra.',
            'items.min' => 'La compra debe incluir al menos un producto.',
            'items.*.product_id.required' => 'Falta el identificador del producto.',
            'items.*.product_id.exists' => 'Uno de los productos seleccionados no existe.',
            'items.*.quantity.required' => 'Debes indicar la cantidad de cada producto.',
            'items.*.quantity.integer' => 'La cantidad debe ser un número entero.',
            'items.*.quantity.min' => 'La cantidad mínima por producto es 1.',
            'receipt.mimes' => 'El comprobante debe ser PDF, JPG, JPEG o PNG.',
            'receipt.max' => 'El comprobante no puede superar los 4 MB.',
        ];
    }
}