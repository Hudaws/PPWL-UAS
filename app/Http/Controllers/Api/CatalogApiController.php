<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\CategoryResource;
use App\Http\Resources\ItemResource;
use App\Http\Resources\TagResource;
use App\Models\Category;
use App\Models\Item;
use App\Models\Tag;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Support\Facades\Cache;

class CatalogApiController extends Controller
{
    /**
     * Return paginated published project items with optional filters.
     */
    public function items(Request $request): AnonymousResourceCollection
    {
        $search = trim((string) $request->query('search', ''));
        $categorySlug = trim((string) $request->query('category', ''));
        $tagSlug = trim((string) $request->query('tag', ''));
        $sort = (string) $request->query('sort', 'latest');
        $perPage = min(max((int) $request->query('per_page', 10), 1), 50);

        $query = Item::query()
            ->with(['category', 'tags'])
            ->where('is_published', true);

        if ($search !== '') {
            $query->where(function ($subQuery) use ($search): void {
                $subQuery->where('title', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%")
                    ->orWhere('partner_name', 'like', "%{$search}%");
            });
        }

        if ($categorySlug !== '') {
            $query->whereHas('category', fn ($q) => $q->where('slug', $categorySlug));
        }

        if ($tagSlug !== '') {
            $query->whereHas('tags', fn ($q) => $q->where('slug', $tagSlug));
        }

        match ($sort) {
            'oldest' => $query->oldest('id'),
            'title' => $query->orderBy('title', 'asc'),
            'title_desc' => $query->orderBy('title', 'desc'),
            'partner' => $query->orderBy('partner_name', 'asc'),
            default => $query->latest('id'),
        };

        return ItemResource::collection($query->paginate($perPage)->withQueryString());
    }

    /**
     * Return a single published project item by slug including its gallery images.
     */
    public function showItem(string $slug): ItemResource
    {
        $item = Item::query()
            ->with(['category', 'tags', 'images'])
            ->where('slug', $slug)
            ->where('is_published', true)
            ->firstOrFail();

        return new ItemResource($item);
    }

    /**
     * Return cached list of categories with published item counts.
     */
    public function categories(): AnonymousResourceCollection
    {
        $categories = Cache::remember(
            Category::CACHE_KEY,
            3600,
            fn () => Category::query()->withCount('items')->orderBy('name')->get()
        );

        return CategoryResource::collection($categories);
    }

    /**
     * Return all tags with item counts.
     */
    public function tags(): AnonymousResourceCollection
    {
        $tags = Tag::query()->withCount('items')->orderBy('name')->get();

        return TagResource::collection($tags);
    }
}
