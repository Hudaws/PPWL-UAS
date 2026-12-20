<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Tag;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class AdminTagController extends Controller
{
    /**
     * Display all tags with inline create/edit forms.
     */
    public function index(): View
    {
        return view('catalog.admin.tags.index', [
            'tags' => Tag::withCount('items')->orderBy('name')->get(),
        ]);
    }

    /**
     * Store a new tag.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:60', 'unique:tags,name'],
        ]);

        Tag::create([
            'name' => $validated['name'],
            'slug' => Str::slug($validated['name']),
        ]);

        return redirect()->route('post.tags.index')->with('success', 'Tag berhasil ditambahkan.');
    }

    /**
     * Update an existing tag.
     */
    public function update(Request $request, Tag $tag): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:60', Rule::unique('tags', 'name')->ignore($tag->id)],
        ]);

        $tag->update([
            'name' => $validated['name'],
            'slug' => Str::slug($validated['name']),
        ]);

        return redirect()->route('post.tags.index')->with('success', 'Tag berhasil diperbarui.');
    }

    /**
     * Delete a tag.
     */
    public function destroy(Tag $tag): RedirectResponse
    {
        $tag->delete();

        return redirect()->route('post.tags.index')->with('success', 'Tag berhasil dihapus.');
    }
}
