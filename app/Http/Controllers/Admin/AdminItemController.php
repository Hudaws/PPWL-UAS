<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreItemRequest;
use App\Http\Requests\UpdateItemRequest;
use App\Models\Category;
use App\Models\Item;
use App\Models\ItemImage;
use App\Models\Tag;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;

class AdminItemController extends Controller
{
    /**
     * Display paginated items for admin management.
     */
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('search', ''));

        $items = Item::query()
            ->with(['category', 'tags'])
            ->withCount('images')
            ->when($search !== '', function ($query) use ($search): void {
                $query->where(function ($subQuery) use ($search): void {
                    $subQuery->where('title', 'like', "%{$search}%")
                        ->orWhere('partner_name', 'like', "%{$search}%");
                });
            })
            ->latest('id')
            ->paginate(10)
            ->withQueryString();

        return view('catalog.admin.items.index', [
            'items' => $items,
            'search' => $search,
        ]);
    }

    /**
     * Show the create item form.
     */
    public function create(): View
    {
        return view('catalog.admin.items.create', [
            'categories' => Category::orderBy('name')->get(),
            'tags' => Tag::orderBy('name')->get(),
        ]);
    }

    /**
     * Persist a newly created item with thumbnail upload and tag syncing.
     */
    public function store(StoreItemRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['slug'] = $this->generateUniqueSlug($data['title']);
        $data['is_published'] = $request->boolean('is_published', true);

        if ($request->hasFile('thumbnail')) {
            $data['thumbnail'] = $request->file('thumbnail')->store('thumbnails', 'public');
        }

        $tagIds = $data['tags'] ?? [];
        unset($data['tags']);

        $item = Item::create($data);
        $item->tags()->sync($tagIds);

        return redirect()
            ->route('post.items.edit', $item)
            ->with('success', 'Proyek berhasil ditambahkan. Anda dapat menambahkan gambar galeri di bawah.');
    }

    /**
     * Show the edit item form along with gallery management.
     */
    public function edit(Item $item): View
    {
        $item->load(['tags', 'images']);

        return view('catalog.admin.items.edit', [
            'item' => $item,
            'categories' => Category::orderBy('name')->get(),
            'tags' => Tag::orderBy('name')->get(),
        ]);
    }

    /**
     * Update an existing item and delete the old thumbnail when replaced.
     */
    public function update(UpdateItemRequest $request, Item $item): RedirectResponse
    {
        $data = $request->validated();
        if ($data['title'] !== $item->title) {
            $data['slug'] = $this->generateUniqueSlug($data['title'], $item->id);
        }
        $data['is_published'] = $request->boolean('is_published');

        if ($request->hasFile('thumbnail')) {
            // Hapus file thumbnail lama agar tidak menjadi file yatim di storage
            if ($item->thumbnail && Storage::disk('public')->exists($item->thumbnail)) {
                Storage::disk('public')->delete($item->thumbnail);
            }

            $data['thumbnail'] = $request->file('thumbnail')->store('thumbnails', 'public');
        }

        $tagIds = $data['tags'] ?? [];
        unset($data['tags']);

        $item->update($data);
        $item->tags()->sync($tagIds);

        return redirect()
            ->route('post.items.edit', $item)
            ->with('success', 'Proyek berhasil diperbarui.');
    }

    /**
     * Delete an item and clean up its thumbnail and gallery files.
     */
    public function destroy(Item $item): RedirectResponse
    {
        if ($item->thumbnail) {
            Storage::disk('public')->delete($item->thumbnail);
        }

        foreach ($item->images as $image) {
            Storage::disk('public')->delete($image->image_path);
        }

        $item->delete();

        return redirect()
            ->route('post.items.index')
            ->with('success', 'Proyek berhasil dihapus beserta file gambarnya.');
    }

    /**
     * Upload one or more gallery images for an item.
     */
    public function storeImages(Request $request, Item $item): RedirectResponse
    {
        $validated = $request->validate([
            'images' => ['required', 'array', 'min:1'],
            'images.*' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'caption' => ['nullable', 'string', 'max:150'],
        ], [
            'images.required' => 'Pilih minimal satu gambar galeri.',
            'images.*.image' => 'Semua file galeri harus berupa gambar.',
            'images.*.mimes' => 'Format gambar galeri harus jpg, jpeg, png, atau webp.',
            'images.*.max' => 'Ukuran setiap gambar maksimal 2 MB.',
        ]);

        foreach ($request->file('images') as $file) {
            $path = $file->store('gallery', 'public');
            ItemImage::create([
                'item_id' => $item->id,
                'image_path' => $path,
                'caption' => $validated['caption'] ?? null,
            ]);
        }

        return redirect()
            ->route('post.items.edit', $item)
            ->with('success', 'Gambar galeri berhasil ditambahkan.');
    }

    /**
     * Delete a single gallery image from storage and database.
     */
    public function destroyImage(Item $item, ItemImage $image): RedirectResponse
    {
        abort_unless($image->item_id === $item->id, 404);

        Storage::disk('public')->delete($image->image_path);
        $image->delete();

        return redirect()
            ->route('post.items.edit', $item)
            ->with('success', 'Gambar galeri berhasil dihapus.');
    }

    /**
     * Generate a unique URL slug for an item title.
     */
    private function generateUniqueSlug(string $title, ?int $ignoreId = null): string
    {
        $baseSlug = Str::slug($title) ?: 'proyek-pad';
        $slug = $baseSlug;
        $counter = 2;

        while (
            Item::query()
                ->where('slug', $slug)
                ->when($ignoreId !== null, fn ($q) => $q->where('id', '!=', $ignoreId))
                ->exists()
        ) {
            $slug = $baseSlug.'-'.$counter;
            $counter++;
        }

        return $slug;
    }
}
