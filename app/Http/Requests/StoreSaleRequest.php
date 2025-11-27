<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use App\Models\Sale;

class StoreSaleRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        // Solo admin y vet pueden crear ventas
        return $this->user()->hasAnyRole(['admin', 'vet']);
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'owner_id'           => ['nullable', 'integer', 'exists:owners,id'],
            'cliente_nombre'     => ['nullable', 'string', 'max:120'],
            'cliente_doc'        => ['nullable', 'string', 'max:50'],
            'metodo_pago'        => ['required', 'in:' . implode(',', Sale::MPAGO)],
            'canal'              => ['required', 'in:' . implode(',', Sale::CANAL)],
            'items'              => ['required', 'array', 'min:1'],
            'items.*.product_id' => ['required', 'integer', 'exists:products,id'],
            'items.*.cantidad'   => ['required', 'integer', 'min:1'],
            
            // ML Fields
            'descuento_aplicado' => ['nullable', 'numeric', 'min:0'],
            'codigo_promocion'   => ['nullable', 'string', 'max:50'],
            'satisfaccion'       => ['nullable', 'integer', 'min:1', 'max:5'],
        ];
    }

    /**
     * Get custom messages for validator errors.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            // Owner
            'owner_id.exists' => 'El dueño seleccionado no existe.',
            
            // Cliente
            'cliente_nombre.max' => 'El nombre del cliente no puede exceder 120 caracteres.',
            'cliente_doc.max' => 'El documento del cliente no puede exceder 50 caracteres.',
            
            // Método de pago
            'metodo_pago.required' => 'Debe seleccionar un método de pago.',
            'metodo_pago.in' => 'El método de pago seleccionado no es válido.',
            
            // Canal
            'canal.required' => 'Debe seleccionar un canal de venta.',
            'canal.in' => 'El canal de venta seleccionado no es válido.',
            
            // Items
            'items.required' => 'Debe agregar al menos un producto a la venta.',
            'items.array' => 'Los items deben ser un arreglo válido.',
            'items.min' => 'Debe agregar al menos un producto a la venta.',
            
            // Items - Product ID
            'items.*.product_id.required' => 'Cada item debe tener un producto seleccionado.',
            'items.*.product_id.integer' => 'El ID del producto debe ser un número entero.',
            'items.*.product_id.exists' => 'Uno de los productos seleccionados no existe.',
            
            // Items - Cantidad
            'items.*.cantidad.required' => 'Cada item debe tener una cantidad.',
            'items.*.cantidad.integer' => 'La cantidad debe ser un número entero.',
            'items.*.cantidad.min' => 'La cantidad mínima es 1 unidad.',
        ];
    }

    /**
     * Get custom attributes for validator errors.
     *
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'owner_id' => 'dueño',
            'cliente_nombre' => 'nombre del cliente',
            'cliente_doc' => 'documento del cliente',
            'metodo_pago' => 'método de pago',
            'canal' => 'canal de venta',
            'items' => 'productos',
            'items.*.product_id' => 'producto',
            'items.*.cantidad' => 'cantidad',
        ];
    }
}
