<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Casts\Attribute;

class ProductSeries extends Model
{
    use HasFactory, SoftDeletes;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'product_id',
        'serial_number',
        'status',
        'current_movement_id',
        'supplier_id',
        'customer_id',
        'purchase_date',
        'sale_date',
        'purchase_price',
        'sale_price',
        'warranty_months',
        'warranty_expiry',
        'notes',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'purchase_date' => 'date',
            'sale_date' => 'date',
            'warranty_expiry' => 'date',
            'purchase_price' => 'decimal:2',
            'sale_price' => 'decimal:2',
        ];
    }

    /**
     * Get the product that owns the series.
     */
    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    /**
     * Get the supplier that owns the series.
     */
    public function supplier(): BelongsTo
    {
        return $this->belongsTo(Supplier::class);
    }

    /**
     * Get the customer that owns the series.
     */
    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    /**
     * Get the current movement for the series.
     */
    public function currentMovement(): BelongsTo
    {
        return $this->belongsTo(Movement::class, 'current_movement_id');
    }

    /**
     * Scope a query to only include available series.
     */
    public function scopeAvailable($query)
    {
        return $query->where('status', 'available');
    }

    /**
     * Scope a query to only include sold series.
     */
    public function scopeSold($query)
    {
        return $query->where('status', 'sold');
    }

    /**
     * Scope a query to filter by product.
     */
    public function scopeByProduct($query, $productId)
    {
        return $query->where('product_id', $productId);
    }

    /**
     * Scope a query to search by serial number.
     */
    public function scopeSearch($query, $search)
    {
        return $query->where('serial_number', 'like', "%{$search}%");
    }

    /**
     * Get the status name.
     */
    protected function statusName(): Attribute
    {
        return Attribute::make(
            get: fn () => match($this->status) {
                'available' => 'Disponible',
                'sold' => 'Vendido',
                'damaged' => 'Dañado',
                'in_transit' => 'En Tránsito',
                default => 'Desconocido'
            }
        );
    }

    /**
     * Check if warranty is active.
     */
    public function isWarrantyActive(): bool
    {
        if (!$this->warranty_expiry) {
            return false;
        }
        
        return $this->warranty_expiry->isFuture();
    }

    /**
     * Get warranty status.
     */
    protected function warrantyStatus(): Attribute
    {
        return Attribute::make(
            get: function () {
                if (!$this->warranty_expiry) {
                    return 'Sin Garantía';
                }
                
                return $this->isWarrantyActive() ? 'Vigente' : 'Vencida';
            }
        );
    }

    /**
     * Calculate profit if sold.
     */
    protected function profit(): Attribute
    {
        return Attribute::make(
            get: function () {
                if ($this->status !== 'sold' || !$this->sale_price || !$this->purchase_price) {
                    return 0;
                }
                
                return $this->sale_price - $this->purchase_price;
            }
        );
    }
}
