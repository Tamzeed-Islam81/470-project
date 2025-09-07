<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Category;
use App\Models\MenuItem;

class MenuController extends Controller
{
    public function index()
    {
        $categories = Category::where('is_active', true)
            ->with(['availableMenuItems' => function($query) {
                $query->orderBy('sort_order');
            }])
            ->orderBy('sort_order')
            ->get();

        return view('menu.index', compact('categories'));
    }

    public function show($slug)
    {
        $menuItem = MenuItem::where('slug', $slug)
            ->where('is_available', true)
            ->with('category')
            ->firstOrFail();

        return view('menu.show', compact('menuItem'));
    }

    public function category($slug)
    {
        $category = Category::where('slug', $slug)
            ->where('is_active', true)
            ->with(['availableMenuItems' => function($query) {
                $query->orderBy('sort_order');
            }])
            ->firstOrFail();

        return view('menu.category', compact('category'));
    }
}
