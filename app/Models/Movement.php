<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Casts\Attribute;

class Movement extends Model
{
    use HasFactory, SoftDeletes;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'type',
        'movement_date',
        'document_type',
        'document_number',
        'supplier_id',
        'customer_id',
        'notes',
        'user_id',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'movement_date' => 'date',
        ];
    }

    /**
     * The "booted" method of the model.
     */
    protected static function booted(): void
    {
        static::creating(function ($movement) {
            if (!$movement->document_number) {
                $movement->document_number = static::generateDocumentNumber($movement->type);
            }
        });
    }

    /**
     * Get the user that created the movement.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the supplier for the movement.
     */
    public function supplier(): BelongsTo
    {
        return $this->belongsTo(Supplier::class);
    }

    /**
     * Get the customer for the movement.
     */
    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    /**
     * Get the details for the movement.
     */
    public function details(): HasMany
    {
        return $this->hasMany(MovementDetail::class);
    }

    /**
     * Get the kardex entries for the movement.
     */
    public function kardexEntries(): HasMany
    {
        return $this->hasMany(KardexEntry::class);
    }

    /**
     * Scope a query to only include entries.
     */
    public function scopeEntries($query)
    {
        return $query->where('type', 'entry');
    }

    /**
     * Scope a query to only include exits.
     */
    public function scopeExits($query)
    {
        return $query->where('type', 'exit');
    }

    /**
     * Scope a query to filter by date range.
     */
    public function scopeByDateRange($query, $startDate, $endDate)
    {
        return $query->whereBetween('movement_date', [$startDate, $endDate]);
    }

    /**
     * Scope a query to search by document number or reference.
     */
    public function scopeSearch($query, $search)
    {
        return $query->where(function ($q) use ($search) {
            $q->where('document_number', 'like', "%{$search}%")
              ->orWhere('document_type', 'like', "%{$search}%");
        });
    }

    /**
     * Scope a query to filter by supplier.
     */
    public function scopeBySupplier($query, $supplierId)
    {
        return $query->where('supplier_id', $supplierId);
    }

    /**
     * Scope a query to filter by customer.
     */
    public function scopeByCustomer($query, $customerId)
    {
        return $query->where('customer_id', $customerId);
    }

    /**
     * Get the type name.
     */
    protected function typeName(): Attribute
    {
        return Attribute::make(
            get: fn () => match($this->type) {
                'entry' => 'Entrada',
                'exit' => 'Salida',
                default => 'Desconocido'
            }
        );
    }

    /**
     * Generate a unique document number.
     */
    public static function generateDocumentNumber(string $type): string
    {
        $prefix = $type === 'entry' ? 'ENT' : 'SAL';
        $date = now()->format('Ymd');

        $lastMovement = static::withTrashed()
            ->where('document_number', 'like', "{$prefix}-{$date}-%")
            ->orderBy('document_number', 'desc')
            ->first();

        if ($lastMovement) {
            $lastNumber = (int) substr($lastMovement->document_number, -4);
            $newNumber = $lastNumber + 1;
        } else {
            $newNumber = 1;
        }

        return sprintf('%s-%s-%04d', $prefix, $date, $newNumber);
    }
}
