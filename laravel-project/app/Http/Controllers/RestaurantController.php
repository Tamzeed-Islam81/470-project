<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Restaurant;
use App\Models\Category;
use App\Models\MenuItem;

class RestaurantController extends Controller
{
    public function index(Request $request)
    {
        $query = Restaurant::where('is_active', true);

        // Search by restaurant name
        if ($request->has('search') && $request->search) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        // If no search, show random restaurants with featured items
        if (!$request->has('search') || !$request->search) {
            $restaurants = $query->with(['categories.menuItems' => function($query) {
                $query->where('is_featured', true)->where('is_available', true);
            }])->inRandomOrder()->take(4)->get();
            
            return view('home', compact('restaurants'));
        }

        $restaurants = $query->paginate(12);

        return view('restaurants.index', compact('restaurants'));
    }

    public function show(Restaurant $restaurant)
    {
        if (!$restaurant->is_active) {
            abort(404);
        }

        $categories = Category::where('is_active', true)
            ->with(['availableMenuItems' => function($query) {
                $query->orderBy('sort_order');
            }])
            ->orderBy('sort_order')
            ->get();

        return view('restaurants.show', compact('restaurant', 'categories'));
    }

    public function menu(Restaurant $restaurant)
    {
        if (!$restaurant->is_active) {
            abort(404);
        }

        $categories = Category::where('is_active', true)
            ->with(['availableMenuItems' => function($query) {
                $query->orderBy('sort_order');
            }])
            ->orderBy('sort_order')
            ->get();

        return view('restaurants.menu', compact('restaurant', 'categories'));
    }

    

    public function store(Request $request)
    {
        $data = $request->validate([
           'name' => 'required',
           'address' => 'required',
           'phone' => 'required',
           'slug' => 'required|unique:restaurants',
           'image' => 'https://nypizzeria.com/wp-content/uploads/2023/05/russos-pizza-1024x819.png',
    ]);

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('restaurant_images', 'public');
     }

        Restaurant::create($data);

        return redirect()->route('restaurants.index');
    }

}
