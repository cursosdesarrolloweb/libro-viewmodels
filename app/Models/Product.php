<?php

namespace App\Models;

use App\Enums\ProductStatus;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'category_id', 'name', 'price', 'description', 'status',
        'available_from', 'is_available',
    ];

    protected $attributes = [
        'status' => 'draft',
        'is_available' => false,
    ];

    protected function casts(): array
    {
        return [
            'status' => ProductStatus::class,
            'available_from' => 'immutable_datetime',
            'is_available' => 'boolean',
        ];
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function isVisible(): bool
    {
        return $this->status === ProductStatus::Published
            && ! $this->available_from?->isFuture();
    }

    public function scopeVisible(Builder $query): void
    {
        $query->where('status', ProductStatus::Published)
            ->where(fn (Builder $query) => $query
                ->whereNull('available_from')
                ->orWhere('available_from', '<=', now()));
    }
}
