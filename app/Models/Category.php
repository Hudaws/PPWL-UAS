<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Cache;

class Category extends Model
{
    use HasFactory;

    public const CACHE_KEY = 'catalog_categories';

    /**
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'slug',
        'description',
    ];

    /**
     * Cache daftar kategori sebagai array biasa (aman dengan serializable_classes=false di Laravel 12),
     * lalu hydrate kembali ke Eloquent Collection.
     *
     * @return Collection<int, static>
     */
    public static function cachedAll(): Collection
    {
        $rows = Cache::remember(
            self::CACHE_KEY,
            3600,
            fn (): array => self::query()
                ->withCount('items')
                ->orderBy('name')
                ->get()
                ->map(fn (self $category): array => [
                    'id' => $category->id,
                    'name' => $category->name,
                    'slug' => $category->slug,
                    'description' => $category->description,
                    'items_count' => $category->items_count,
                ])
                ->all()
        );

        return self::hydrate($rows);
    }

    /**
     * @return HasMany<Item, $this>
     */
    public function items(): HasMany
    {
        return $this->hasMany(Item::class);
    }
}
