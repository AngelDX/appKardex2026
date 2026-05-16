<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Casts\Attribute;

class Supplier extends Model
{
    use HasFactory, SoftDeletes;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'code',
        'business_name',
        'trade_name',
        'document_type',
        'document_number',
        'address',
        'phone',
        'email',
        'contact_person',
        'notes',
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
            'active' => 'boolean',
        ];
    }

    /**
     * Get the movements for the supplier.
     */
    public function movements(): HasMany
    {
        return $this->hasMany(Movement::class);
    }

    /**
     * Get the product series for the supplier.
     */
    public function productSeries(): HasMany
    {
        return $this->hasMany(ProductSeries::class);
    }

    /**
     * Scope a query to only include active suppliers.
     */
    public function scopeActive($query)
    {
        return $query->where('active', true);
    }

    /**
     * Scope a query to search by business name, code or document number.
     */
    public function scopeSearch($query, $search)
    {
        return $query->where(function ($q) use ($search) {
            $q->where('business_name', 'like', "%{$search}%")
              ->orWhere('trade_name', 'like', "%{$search}%")
              ->orWhere('code', 'like', "%{$search}%")
              ->orWhere('document_number', 'like', "%{$search}%");
        });
    }

    /**
     * Get the display name (trade name or business name).
     */
    protected function displayName(): Attribute
    {
        return Attribute::make(
            get: fn () => $this->trade_name ?: $this->business_name
        );
    }

    /**
     * Get the formatted document.
     */
    protected function formattedDocument(): Attribute
    {
        return Attribute::make(
            get: fn () => "{$this->document_type}: {$this->document_number}"
        );
    }
}
