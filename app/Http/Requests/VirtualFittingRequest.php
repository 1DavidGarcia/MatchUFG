<?php

declare(strict_types=1);

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

/**
 * VirtualFittingRequest — Validación de subida de imagen del Probador Virtual
 *
 * Seguridad Anti-XSS / Anti-Upload-Attack:
 *   La validación se realiza en dos capas complementarias:
 *
 *   1. EXTENSIÓN (mimes): Primera línea de defensa. Rápida, pero burlable
 *      renombrando un archivo malicioso con extensión .jpg.
 *
 *   2. TIPO MIME REAL (mimetypes): Laravel usa finfo_file() o mime_content_type()
 *      para leer los magic bytes del archivo binario, independientemente de la
 *      extensión declarada. Esto detecta, por ejemplo, un .php renombrado a .jpg.
 *
 *   Ambas reglas son OBLIGATORIAS. Si alguna falla, el archivo se rechaza.
 *
 *   Riesgo adicional mitigado:
 *     - max:5120 (5 MB) previene ataques de denegación de servicio por archivos enormes.
 *     - dimensions() previene imágenes de 1x1 pixel usadas para fingerprinting.
 */
final class VirtualFittingRequest extends FormRequest
{
    /**
     * Determina si el usuario tiene autorización para hacer esta petición.
     * La autorización real se maneja vía middleware auth + políticas.
     */
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    /**
     * Reglas de validación.
     *
     * @return array<string, array<int, mixed>|string>
     */
    public function rules(): array
    {
        return [
            'product_id' => [
                'required',
                'integer',
                'exists:products,id',
            ],

            'user_photo' => [
                'required',
                'file',

                // Capa 1: Validación de extensión declarada
                'mimes:jpg,jpeg,png,webp',

                // Capa 2: Validación del tipo MIME REAL (magic bytes del binario)
                // Esto es lo que previene la subida de archivos maliciosos
                // disfrazados con extensiones de imagen válidas.
                'mimetypes:image/jpeg,image/png,image/webp',

                // Tamaño máximo: 5 MB (5120 KB)
                'max:5120',

                // Dimensiones mínimas para asegurar que es una foto real de persona
                'dimensions:min_width=200,min_height=200,max_width=8000,max_height=8000',
            ],
        ];
    }

    /**
     * Mensajes de error personalizados en español.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'product_id.required' => 'Debes seleccionar un producto para el probador.',
            'product_id.exists'   => 'El producto seleccionado no existe.',

            'user_photo.required'   => 'Debes subir una foto tuya para usar el probador.',
            'user_photo.mimes'      => 'La foto debe ser un archivo de imagen (JPG, PNG o WebP).',
            'user_photo.mimetypes'  => 'El archivo no es una imagen válida. Por seguridad, solo se aceptan imágenes reales.',
            'user_photo.max'        => 'La foto no debe superar 5 MB.',
            'user_photo.dimensions' => 'La imagen debe tener al menos 200x200 píxeles y no más de 8000x8000.',
        ];
    }
}
