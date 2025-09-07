<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\Category;
use App\Models\MenuItem;
use Illuminate\Support\Facades\DB;

class AdminController extends Controller
{
    public function dashboard()
    {
        $todayOrders = Order::whereDate('created_at', today())->count();
        $pendingOrders = Order::where('status', 'pending')->count();
        $totalRevenue = Order::where('status', 'delivered')->sum('total_amount');
        $recentOrders = Order::with('orderItems')->latest()->take(5)->get();

        return view('admin.dashboard', compact('todayOrders', 'pendingOrders', 'totalRevenue', 'recentOrders'));
    }

    public function orders()
    {
        $orders = Order::with('orderItems.menuItem')->latest()->paginate(20);
        return view('admin.orders', compact('orders'));
    }

    public function updateOrderStatus(Request $request, Order $order)
    {
        $request->validate([
            'status' => 'required|in:pending,accepted,preparing,ready,out_for_delivery,delivered,cancelled'
        ]);

        $order->update(['status' => $request->status]);

        return redirect()->back()->with('success', 'Order status updated successfully');
    }

    public function menu()
    {
        $categories = Category::with('menuItems')->orderBy('sort_order')->get();
        return view('admin.menu', compact('categories'));
    }

    public function storeCategory(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'sort_order' => 'nullable|integer'
        ]);

        Category::create($request->all());

        return redirect()->back()->with('success', 'Category created successfully');
    }

    public function storeMenuItem(Request $request)
    {
        $request->validate([
            'category_id' => 'required|exists:categories,id',
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'prep_time' => 'nullable|integer|min:1',
            'ingredients' => 'nullable|string',
            'allergens' => 'nullable|string'
        ]);

        MenuItem::create($request->all());

        return redirect()->back()->with('success', 'Menu item created successfully');
    }

    public function updateMenuItem(Request $request, MenuItem $menuItem)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'prep_time' => 'nullable|integer|min:1',
            'ingredients' => 'nullable|string',
            'allergens' => 'nullable|string',
            'is_available' => 'boolean'
        ]);

        $menuItem->update($request->all());

        return redirect()->back()->with('success', 'Menu item updated successfully');
    }

    public function deleteMenuItem(MenuItem $menuItem)
    {
        $menuItem->delete();
        return redirect()->back()->with('success', 'Menu item deleted successfully');
    }
}
