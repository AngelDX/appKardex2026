<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class KardexEntry extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'product_id',
        'movement_id',
        'movement_detail_id',
        'date',
        'document_number',
        'type',
        'subtype',
        'entry_quantity',
        'entry_unit_cost',
        'entry_total',
        'exit_quantity',
        'exit_unit_cost',
        'exit_total',
        'balance_quantity',
        'balance_unit_cost',
        'balance_total',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'date' => 'date',
            'entry_quantity' => 'decimal:2',
            'entry_unit_cost' => 'decimal:2',
            'entry_total' => 'decimal:2',
            'exit_quantity' => 'decimal:2',
            'exit_unit_cost' => 'decimal:2',
            'exit_total' => 'decimal:2',
            'balance_quantity' => 'decimal:2',
            'balance_unit_cost' => 'decimal:2',
            'balance_total' => 'decimal:2',
        ];
    }

    /**
     * Get the product that owns the kardex entry.
     */
    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    /**
     * Get the movement that owns the kardex entry.
     */
    public function movement(): BelongsTo
    {
        return $this->belongsTo(Movement::class);
    }

    /**
     * Get the movement detail that owns the kardex entry.
     */
    public function movementDetail(): BelongsTo
    {
        return $this->belongsTo(MovementDetail::class);
    }

    /**
     * Scope a query to filter by product.
     */
    public function scopeByProduct($query, $productId)
    {
        return $query->where('product_id', $productId);
    }

    /**
     * Scope a query to filter by date range.
     */
    public function scopeByDateRange($query, $startDate, $endDate)
    {
        return $query->whereBetween('date', [$startDate, $endDate]);
    }

    /**
     * Scope a query to order by date and id.
     */
    public function scopeOrdered($query)
    {
        return $query->orderBy('date', 'asc')->orderBy('id', 'asc');
    }
}
