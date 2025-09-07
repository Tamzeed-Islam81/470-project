<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Restaurant;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AdminRestaurantController extends Controller
{
    public function index()
    {
        $restaurants = Restaurant::with('users')->paginate(20);
        return view('admin.restaurants.index', compact('restaurants'));
    }

    public function create()
    {
        return view('admin.restaurants.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'address' => 'required|string|max:500',
            'phone' => 'required|string|max:20',
            'email' => 'required|email|max:255',
            'delivery_fee' => 'required|numeric|min:0',
            'min_order_amount' => 'required|integer|min:0',
            'estimated_delivery_time' => 'required|integer|min:1',
            'manager_name' => 'required|string|max:255',
            'manager_email' => 'required|email|unique:users,email',
            'manager_password' => 'required|string|min:8',
        ]);

        // Create restaurant
        $restaurant = Restaurant::create([
            'name' => $request->name,
            'description' => $request->description,
            'address' => $request->address,
            'phone' => $request->phone,
            'email' => $request->email,
            'delivery_fee' => $request->delivery_fee,
            'min_order_amount' => $request->min_order_amount,
            'estimated_delivery_time' => $request->estimated_delivery_time,
            'is_active' => true,
        ]);

        // Create restaurant manager
        User::create([
            'name' => $request->manager_name,
            'email' => $request->manager_email,
            'password' => Hash::make($request->manager_password),
            'role' => 'manager',
            'restaurant_id' => $restaurant->id,
            'email_verified_at' => now(),
        ]);

        return redirect()->route('admin.restaurants.index')
            ->with('success', 'Restaurant and manager created successfully!');
    }

    public function show(Restaurant $restaurant)
    {
        $restaurant->load('users', 'categories.menuItems');
        return view('admin.restaurants.show', compact('restaurant'));
    }

    public function edit(Restaurant $restaurant)
    {
        return view('admin.restaurants.edit', compact('restaurant'));
    }

    public function update(Request $request, Restaurant $restaurant)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'address' => 'required|string|max:500',
            'phone' => 'required|string|max:20',
            'email' => 'required|email|max:255',
            'delivery_fee' => 'required|numeric|min:0',
            'min_order_amount' => 'required|integer|min:0',
            'estimated_delivery_time' => 'required|integer|min:1',
            'is_active' => 'boolean',
        ]);

        $restaurant->update($request->all());

        return redirect()->route('admin.restaurants.index')
            ->with('success', 'Restaurant updated successfully!');
    }

    public function destroy(Restaurant $restaurant)
    {
        // Check if restaurant has orders
        if ($restaurant->orders()->count() > 0) {
            return redirect()->back()
                ->with('error', 'Cannot delete restaurant with existing orders.');
        }

        // Delete associated users (except admin)
        $restaurant->users()->where('role', '!=', 'admin')->delete();
        
        // Delete restaurant
        $restaurant->delete();

        return redirect()->route('admin.restaurants.index')
            ->with('success', 'Restaurant deleted successfully!');
    }

    public function toggleStatus(Restaurant $restaurant)
    {
        $restaurant->update(['is_active' => !$restaurant->is_active]);
        
        $status = $restaurant->is_active ? 'activated' : 'deactivated';
        return redirect()->back()
            ->with('success', "Restaurant {$status} successfully!");
    }
}
