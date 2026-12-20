<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class AdminCategoryController extends Controller
{
    /**
     * Display all categories with inline create/edit forms.
     */
    public function index(): View
    {
        return view('catalog.admin.categories.index', [
            'categories' => Category::withCount('items')->orderBy('name')->get(),
        ]);
    }

    /**
     * Store a new category and invalidate the category cache.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100', 'unique:categories,name'],
            'description' => ['nullable', 'string', 'max:500'],
        ]);

        Category::create([
            'name' => $validated['name'],
            'slug' => Str::slug($validated['name']),
            'description' => $validated['description'] ?? null,
        ]);

        Cache::forget(Category::CACHE_KEY);

        return redirect()->route('post.categories.index')->with('success', 'Kategori berhasil ditambahkan.');
    }

    /**
     * Update a category and invalidate the category cache.
     */
    public function update(Request $request, Category $category): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100', Rule::unique('categories', 'name')->ignore($category->id)],
            'description' => ['nullable', 'string', 'max:500'],
        ]);

        $category->update([
            'name' => $validated['name'],
            'slug' => Str::slug($validated['name']),
            'description' => $validated['description'] ?? null,
        ]);

        Cache::forget(Category::CACHE_KEY);

        return redirect()->route('post.categories.index')->with('success', 'Kategori berhasil diperbarui dan cache dibersihkan.');
    }

    /**
     * Delete a category and invalidate the category cache.
     */
    public function destroy(Category $category): RedirectResponse
    {
        $category->delete();

        Cache::forget(Category::CACHE_KEY);

        return redirect()->route('post.categories.index')->with('success', 'Kategori berhasil dihapus.');
    }
}
