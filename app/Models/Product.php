<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * Modelo Eloquent: Product
 *
 * Tabla: products
 * Producto del catálogo de ropa.
 *
 * @property int              $id
 * @property int              $category_id
 * @property string           $sku
 * @property string           $name
 * @property string           $slug
 * @property string|null      $description
 * @property float            $price
 * @property float|null       $compare_price
 * @property int              $stock
 * @property bool             $track_inventory
 * @property string|null      $main_image_path
 * @property array|null       $sizes
 * @property array|null       $colors
 * @property string|null      $gender
 * @property string|null      $material
 * @property bool             $is_active
 * @property bool             $is_featured
 * @property \Carbon\Carbon   $created_at
 * @property \Carbon\Carbon   $updated_at
 * @property \Carbon\Carbon|null $deleted_at
 */
final class Product extends Model
{
    use HasFactory;
    use SoftDeletes;

    /**
     * @var array<int, string>
     */
    protected $fillable = [
        'category_id',
        'sku',
        'name',
        'slug',
        'description',
        'price',
        'compare_price',
        'stock',
        'track_inventory',
        'main_image_path',
        'sizes',
        'colors',
        'gender',
        'material',
        'is_active',
        'is_featured',
        'discount_percentage',
    ];

    /**
     * @var array<string, string>
     */
    protected $casts = [
        'price'           => 'decimal:2',
        'compare_price'   => 'decimal:2',
        'stock'           => 'integer',
        'track_inventory' => 'boolean',
        'is_active'       => 'boolean',
        'is_featured'     => 'boolean',
        'sizes'           => 'array',  // JSON → PHP array automáticamente
        'colors'          => 'array',  // JSON → PHP array automáticamente
        'discount_percentage' => 'integer',
    ];

    // ─── Relaciones ───────────────────────────────────────────────────────────

    /**
     * Categoría a la que pertenece el producto.
     *
     * @return BelongsTo<Category, Product>
     */
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    /**
     * Pruebas virtuales asociadas a este producto.
     *
     * @return HasMany<VirtualFitting>
     */
    public function virtualFittings(): HasMany
    {
        return $this->hasMany(VirtualFitting::class);
    }

    /**
     * Banners asociados a este producto.
     *
     * @return HasMany<Banner>
     */
    public function banners(): HasMany
    {
        return $this->hasMany(Banner::class);
    }

    /**
     * Galería de imágenes adicionales.
     *
     * @return HasMany<ProductImage>
     */
    public function images(): HasMany
    {
        return $this->hasMany(ProductImage::class)->orderBy('sort_order');
    }

    public function orderItems(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }



    // ─── Accessors ────────────────────────────────────────────────────────────

    /**
     * Indica si el producto tiene stock disponible.
     */
    public function getIsInStockAttribute(): bool
    {
        if (! $this->track_inventory) {
            return true;
        }

        return $this->stock > 0;
    }

    /**
     * Porcentaje de descuento respecto al precio de comparación.
     * Retorna null si no hay precio de comparación.
     */
    public function getDiscountPercentageAttribute(?int $value): ?int
    {
        // Priorizar el valor de la columna física
        if ($value > 0) {
            return $value;
        }

        // Si no hay valor físico, calcular basado en compare_price (fallback)
        if ($this->compare_price === null || $this->compare_price <= $this->price) {
            return null;
        }

        return (int) round((1 - ($this->price / $this->compare_price)) * 100);
    }

    /**
     * Obtiene el precio final después de aplicar el descuento.
     */
    public function getFinalPriceAttribute(): float
    {
        if ($this->discount_percentage > 0) {
            return (float) ($this->price * (1 - ($this->discount_percentage / 100)));
        }

        return (float) $this->price;
    }
}

