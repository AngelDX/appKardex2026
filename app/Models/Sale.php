<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Casts\Attribute;

class Sale extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'document_number',
        'document_type',
        'sale_date',
        'customer_id',
        'payment_method',
        'status',
        'subtotal',
        'igv',
        'total',
        'notes',
        'user_id',
    ];

    protected function casts(): array
    {
        return [
            'sale_date' => 'date',
            'subtotal' => 'decimal:2',
            'igv' => 'decimal:2',
            'total' => 'decimal:2',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function ($sale) {
            if (!$sale->document_number) {
                $sale->document_number = static::generateDocumentNumber($sale->document_type);
            }
        });
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    public function details(): HasMany
    {
        return $this->hasMany(SaleDetail::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    protected function documentTypeName(): Attribute
    {
        return Attribute::make(
            get: fn () => match($this->document_type) {
                'BOLETA' => 'Boleta de Venta',
                'FACTURA' => 'Factura',
                'NOTA_VENTA' => 'Nota de Venta',
                default => 'Desconocido'
            }
        );
    }

    protected function paymentMethodName(): Attribute
    {
        return Attribute::make(
            get: fn () => match($this->payment_method) {
                'EFECTIVO' => 'Efectivo',
                'TARJETA' => 'Tarjeta',
                'TRANSFERENCIA' => 'Transferencia',
                'YAPE' => 'Yape',
                'PLIN' => 'Plin',
                default => 'Desconocido'
            }
        );
    }

    protected function statusName(): Attribute
    {
        return Attribute::make(
            get: fn () => match($this->status) {
                'PENDIENTE' => 'Pendiente',
                'PAGADO' => 'Pagado',
                'ANULADO' => 'Anulado',
                default => 'Desconocido'
            }
        );
    }

    public function scopeByDateRange($query, $startDate, $endDate)
    {
        return $query->whereBetween('sale_date', [$startDate, $endDate]);
    }

    public function scopeByStatus($query, $status)
    {
        return $query->where('status', $status);
    }

    public function scopeSearch($query, $search)
    {
        return $query->where(function ($q) use ($search) {
            $q->where('document_number', 'like', "%{$search}%")
              ->orWhereHas('customer', function ($q) use ($search) {
                  $q->where('business_name', 'like', "%{$search}%");
              });
        });
    }

    public static function generateDocumentNumber(string $type): string
    {
        $prefix = match($type) {
            'BOLETA' => 'B001',
            'FACTURA' => 'F001',
            'NOTA_VENTA' => 'NV01',
        };

        $lastSale = static::withTrashed()
            ->where('document_number', 'like', "{$prefix}-%")
            ->orderBy('document_number', 'desc')
            ->first();

        if ($lastSale) {
            $lastNumber = (int) substr($lastSale->document_number, -8);
            $newNumber = $lastNumber + 1;
        } else {
            $newNumber = 1;
        }

        return sprintf('%s-%08d', $prefix, $newNumber);
    }
}
