<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Casts\Attribute;

class Product extends Model
{
    use HasFactory, SoftDeletes;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'category_id',
        'code',
        'name',
        'description',
        'unit',
        'purchase_price',
        'sale_price',
        'current_stock',
        'min_stock',
        'max_stock',
        'valuation_method',
        'has_serial_control',
        'active',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'purchase_price' => 'decimal:2',
            'sale_price' => 'decimal:2',
            'current_stock' => 'decimal:2',
            'min_stock' => 'decimal:2',
            'max_stock' => 'decimal:2',
            'has_serial_control' => 'boolean',
            'active' => 'boolean',
        ];
    }

    /**
     * Get the category that owns the product.
     */
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    /**
     * Get the movement details for the product.
     */
    public function movementDetails(): HasMany
    {
        return $this->hasMany(MovementDetail::class);
    }

    /**
     * Get the kardex entries for the product.
     */
    public function kardexEntries(): HasMany
    {
        return $this->hasMany(KardexEntry::class);
    }

    /**
     * Get the product series for the product.
     */
    public function productSeries(): HasMany
    {
        return $this->hasMany(ProductSeries::class);
    }

    /**
     * Get available product series.
     */
    public function availableSeries(): HasMany
    {
        return $this->hasMany(ProductSeries::class)->where('status', 'available');
    }

    /**
     * Scope a query to only include active products.
     */
    public function scopeActive($query)
    {
        return $query->where('active', true);
    }

    /**
     * Scope a query to only include products with low stock.
     */
    public function scopeLowStock($query)
    {
        return $query->whereColumn('current_stock', '<=', 'min_stock')
                    ->where('active', true);
    }

    /**
     * Scope a query to only include products with over stock.
     */
    public function scopeOverStock($query)
    {
        return $query->whereNotNull('max_stock')
                    ->whereColumn('current_stock', '>=', 'max_stock')
                    ->where('active', true);
    }

    /**
     * Scope a query to search by name or code.
     */
    public function scopeSearch($query, $search)
    {
        return $query->where(function ($q) use ($search) {
            $q->where('name', 'like', "%{$search}%")
              ->orWhere('code', 'like', "%{$search}%");
        });
    }

    /**
     * Scope a query to filter by category.
     */
    public function scopeByCategory($query, $categoryId)
    {
        return $query->where('category_id', $categoryId);
    }

    /**
     * Scope a query to only include products with serial control.
     */
    public function scopeWithSerialControl($query)
    {
        return $query->where('has_serial_control', true);
    }

    /**
     * Check if product has low stock.
     */
    public function isLowStock(): bool
    {
        return $this->current_stock <= $this->min_stock;
    }

    /**
     * Check if product has over stock.
     */
    public function isOverStock(): bool
    {
        return $this->max_stock && $this->current_stock >= $this->max_stock;
    }

    /**
     * Get the stock status.
     */
    protected function stockStatus(): Attribute
    {
        return Attribute::make(
            get: function () {
                if ($this->isLowStock()) {
                    return 'low';
                }
                if ($this->isOverStock()) {
                    return 'over';
                }
                return 'normal';
            }
        );
    }

    /**
     * Get the valuation method name.
     */
    protected function valuationMethodName(): Attribute
    {
        return Attribute::make(
            get: fn () => match($this->valuation_method) {
                'fifo' => 'PEPS',
                'average' => 'Promedio Ponderado',
                default => 'Desconocido'
            }
        );
    }

    /**
     * Get the stock value.
     */
    protected function stockValue(): Attribute
    {
        return Attribute::make(
            get: fn () => $this->current_stock * $this->purchase_price
        );
    }

    /**
     * Update current stock based on series (for products with serial control).
     */
    public function updateStockFromSeries(): void
    {
        if ($this->has_serial_control) {
            $this->current_stock = $this->availableSeries()->count();
            $this->save();
        }
    }

    /**
     * Get the sale details for the product.
     */
    public function saleDetails(): HasMany
    {
        return $this->hasMany(SaleDetail::class);
    }
}
