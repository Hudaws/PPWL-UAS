<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\ContactMessage;
use App\Models\Item;
use App\Models\Tag;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Display the catalog admin dashboard with 5 summary cards.
     */
    public function index(): View
    {
        return view('catalog.admin.dashboard', [
            'totalItems' => Item::count(),
            'totalCategories' => Category::count(),
            'totalTags' => Tag::count(),
            'unreadMessages' => ContactMessage::where('is_read', false)->count(),
            'latestItems' => Item::with('category')->latest('id')->limit(5)->get(),
        ]);
    }
}
