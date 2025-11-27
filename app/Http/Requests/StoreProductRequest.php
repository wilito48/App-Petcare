<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreProductRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->user()->can('create', \App\Models\Product::class);
    }

    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        return [
            'sku' => ['nullable', 'string', 'max:50', Rule::unique('products', 'sku')],
            'nombre' => ['required', 'string', 'min:3', 'max:50'],
            'descripcion' => ['nullable', 'string', 'max:1000'],
            'precio_compra' => ['required', 'numeric', 'min:0'],
            'precio_venta' => ['required', 'numeric', 'min:0'],
            'existencias' => ['required', 'integer', 'min:0'],
            'stock_minimo' => ['required', 'integer', 'min:0'],
            'unidad' => ['required', 'string', 'max:20'],
            'impuesto' => ['required', 'numeric', 'min:0', 'max:99.99'],
            'activo' => ['required', 'boolean'],
            'foto' => ['nullable', 'image', 'max:5120'],
            'proveedor_id' => ['nullable', 'integer', 'exists:proveedors,id'],
            'lead_time_dias' => ['nullable', 'integer', 'min:0', 'max:365'],
            // ML Fields
            'categoria' => ['nullable', 'string', 'max:50'],
            'subcategoria' => ['nullable', 'string', 'max:50'],
            'especies_aplicables' => ['nullable', 'array'],
            'especies_aplicables.*' => ['string', 'in:perro,gato,ave,roedor,otro'],
            'estacional' => ['nullable', 'boolean'],
            'temporada' => ['nullable', 'string', Rule::in(['verano', 'invierno', 'todo_año'])],
            // Discount Fields
            'descuento_porcentaje' => ['nullable', 'numeric', 'min:0', 'max:100'],
            'fecha_fin_descuento' => ['nullable', 'date', 'after_or_equal:today'],
        ];
    }

    /**
     * Get custom messages for validator errors.
     */
    public function messages(): array
    {
        return [
            'sku.unique' => 'Ya existe un producto con este SKU.',
            'nombre.required' => 'El nombre del producto es obligatorio.',
            'nombre.min' => 'El nombre debe tener al menos 3 caracteres.',
            'precio_compra.min' => 'El precio de compra no puede ser negativo.',
            'precio_venta.min' => 'El precio de venta no puede ser negativo.',
            'foto.image' => 'El archivo debe ser una imagen válida.',
            'foto.max' => 'La imagen no debe superar los 5 MB.',
            'proveedor_id.exists' => 'El proveedor seleccionado no existe.',
            'descuento_porcentaje.max' => 'El descuento no puede ser mayor a 100%.',
            'fecha_fin_descuento.after_or_equal' => 'La fecha de fin debe ser hoy o posterior.',
        ];
    }

    /**
     * Prepare the data for validation.
     */
    protected function prepareForValidation(): void
    {
        // Normaliza 'activo' (select 1/0) a boolean
        $this->merge([
            'activo'     => $this->boolean('activo'),
            // Checkbox: si no viene, queda false
            'estacional' => $this->boolean('estacional'),
        ]);

        // Si vienen vacíos, guardamos null
        if ($this->has('descuento_porcentaje') && $this->descuento_porcentaje === '') {
            $this->merge([
                'descuento_porcentaje' => null,
            ]);
        }

        if ($this->has('fecha_fin_descuento') && $this->fecha_fin_descuento === '') {
            $this->merge([
                'fecha_fin_descuento' => null,
            ]);
        }

        // ⚠️ OJO: ya NO convertimos especies_aplicables a JSON aquí.
        // Se valida como array primero y luego se transforma en validated().
    }

    /**
     * Post-procesa los datos VALIDADOS antes de entregarlos al controller.
     */
    public function validated($key = null, $default = null)
    {
        $data = parent::validated($key, $default);

        // Convertir especies_aplicables (array) a JSON para guardar en BD
        if (isset($data['especies_aplicables']) && is_array($data['especies_aplicables'])) {
            $data['especies_aplicables'] = json_encode($data['especies_aplicables']);
        } else {
            $data['especies_aplicables'] = null;
        }

        return $data;
    }
}
