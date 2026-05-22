<?php

declare(strict_types=1);

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * ProductRequest — Validación de Productos para Admin
 *
 * Fix crítico (PostgreSQL):
 *   La regla 'unique:products,sku,' . $this->route('product') generaba:
 *     WHERE sku = ? AND id <> ''
 *   Postgres falla porque "id" es bigint y '' es un string vacío.
 *
 *   Solución: usar Rule::unique()->ignore() con el ID casteado a int o null.
 *   Cuando $productId es null (ruta store), Eloquent NO añade la cláusula ignore.
 *   Cuando $productId es un int (ruta update), añade: AND id <> 42 (tipo correcto).
 */
final class ProductRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        // Obtener el ID del producto en edición, casteado a int o null.
        // $this->route('product') puede ser: null (store), string numérico, o un Model (si route model binding).
        $routeProduct = $this->route('product');

        $productId = match (true) {
            $routeProduct instanceof \App\Models\Product => $routeProduct->id,
            is_numeric($routeProduct)                   => (int) $routeProduct,
            default                                     => null,   // store: sin cláusula ignore
        };

        return [
            'category_id' => [
                'required',
                'integer',
                Rule::exists('categories', 'id'),
            ],
            'name' => [
                'required',
                'string',
                'max:200',
            ],
            'sku' => [
                'nullable',
                'string',
                'max:50',
                Rule::unique('products', 'sku')->ignore($productId),
            ],

            'price' => [
                'required',
                'numeric',
                'min:0',
                'max:9999999.99',
            ],
            'compare_price' => [
                'nullable',
                'numeric',
                'min:0',
            ],
            'stock' => [
                'required',
                'integer',
                'min:0',
            ],
            'image' => [
                'nullable',
                'image',
                'mimes:jpeg,png,jpg,webp',
                'max:2048',
            ],
            'description' => [
                'nullable',
                'string',
                'max:5000',
            ],
            'is_active' => [
                'boolean',
            ],
            'is_featured' => [
                'boolean',
            ],
            'discount_percentage' => [
                'nullable',
                'integer',
                'min:0',
                'max:100',
            ],
        ];

    }

    public function messages(): array
    {
        return [
            'category_id.required' => 'Debes seleccionar una categoría.',
            'category_id.exists'   => 'La categoría seleccionada no existe.',
            'name.required'        => 'El nombre del producto es obligatorio.',
            'sku.required'         => 'El SKU es obligatorio.',
            'sku.unique'           => 'Este SKU ya está registrado por otro producto.',
            'price.required'       => 'El precio es obligatorio.',
            'price.numeric'        => 'El precio debe ser un número.',
            'stock.required'       => 'El stock es obligatorio.',
            'stock.integer'        => 'El stock debe ser un número entero.',
            'image.image'          => 'El archivo debe ser una imagen.',
            'image.mimes'          => 'La imagen debe ser JPG, PNG o WEBP.',
            'image.max'            => 'La imagen no debe superar 2 MB.',
        ];
    }
}
