<?php

namespace App\Models;

use Database\Factories\ProductFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;

#[Fillable(['category_id', 'name', 'slug', 'description', 'price', 'stock', 'image', 'is_active'])]
class Product extends Model
{
    /** @use HasFactory<ProductFactory> */
    use HasFactory;

    protected function casts(): array
    {
        return [
            'price' => 'decimal:2',
            'stock' => 'integer',
            'is_active' => 'boolean',
        ];
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class);
    }

    public function averageRating(): float
    {
        return round((float) $this->reviews()->avg('rating'), 1);
    }

    public function reviewsCount(): int
    {
        return $this->reviews()->count();
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function scopeActive(Builder $query): void
    {
        $query->where('is_active', true);
    }

    private const PLACEHOLDER_COLORS = [
        'procesadores' => ['1e3a5f', '60a5fa'],
        'placas-madre' => ['27272e', '94a3b8'],
        'tarjetas-graficas' => ['1e3a2f', '34d399'],
        'memoria-ram' => ['3f2e1e', 'fbbf24'],
        'almacenamiento' => ['2e1e3f', 'c084fc'],
        'fuentes-de-poder' => ['3f1e2e', 'fb7185'],
        'gabinetes' => ['1e2a3f', '38bdf8'],
        'refrigeracion' => ['1e3f3a', '2dd4bf'],
    ];

    public function imageUrl(): string
    {
        if ($this->image) {
            return Storage::disk('public')->url($this->image);
        }

        [$background, $text] = self::PLACEHOLDER_COLORS[$this->category?->slug] ?? ['1e293b', '38bdf8'];

        return sprintf(
            'https://placehold.co/600x600/%s/%s?text=%s&font=roboto',
            $background,
            $text,
            urlencode($this->name)
        );
    }

    public function inStock(): bool
    {
        return $this->stock > 0;
    }
}
