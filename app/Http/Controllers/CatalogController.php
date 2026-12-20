<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Item;
use App\Models\Tag;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\View\View;

class CatalogController extends Controller
{
    /**
     * Display the paginated public project catalog with search, filters, and sorting.
     */
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('search', ''));
        $categorySlug = trim((string) $request->query('category', ''));
        $tagSlug = trim((string) $request->query('tag', ''));
        $sort = (string) $request->query('sort', 'latest');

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
            $query->whereHas('category', function ($categoryQuery) use ($categorySlug): void {
                $categoryQuery->where('slug', $categorySlug);
            });
        }

        if ($tagSlug !== '') {
            $query->whereHas('tags', function ($tagQuery) use ($tagSlug): void {
                $tagQuery->where('slug', $tagSlug);
            });
        }

        match ($sort) {
            'oldest' => $query->oldest('id'),
            'title' => $query->orderBy('title', 'asc'),
            'title_desc' => $query->orderBy('title', 'desc'),
            'partner' => $query->orderBy('partner_name', 'asc'),
            default => $query->latest('id'),
        };

        $items = $query->paginate(9)->withQueryString();

        $categories = Cache::remember(
            Category::CACHE_KEY,
            3600,
            fn () => Category::query()->withCount('items')->orderBy('name')->get()
        );

        $tags = Tag::query()->withCount('items')->orderBy('name')->get();

        return view('catalog.index', [
            'items' => $items,
            'categories' => $categories,
            'tags' => $tags,
            'filters' => [
                'search' => $search,
                'category' => $categorySlug,
                'tag' => $tagSlug,
                'sort' => $sort,
            ],
        ]);
    }

    /**
     * Display a single published project item along with its gallery images.
     */
    public function show(string $slug): View
    {
        $item = Item::query()
            ->with(['category', 'tags', 'images'])
            ->where('slug', $slug)
            ->where('is_published', true)
            ->firstOrFail();

        $relatedItems = Item::query()
            ->with('category')
            ->where('category_id', $item->category_id)
            ->where('id', '!=', $item->id)
            ->where('is_published', true)
            ->latest('id')
            ->limit(3)
            ->get();

        return view('catalog.show', [
            'item' => $item,
            'relatedItems' => $relatedItems,
        ]);
    }
}
