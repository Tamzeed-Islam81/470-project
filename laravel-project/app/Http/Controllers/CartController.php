<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\MenuItem;
use Illuminate\Support\Facades\Session;

class CartController extends Controller
{
    public function index()
    {
        $cart = Session::get('cart', []);
        $cartItems = [];
        $total = 0;

        foreach ($cart as $id => $details) {
            $menuItem = MenuItem::find($id);
            if ($menuItem && $menuItem->is_available) {
                $cartItems[] = [
                    'item' => $menuItem,
                    'quantity' => $details['quantity'],
                    'special_instructions' => $details['special_instructions'] ?? '',
                    'modifiers' => $details['modifiers'] ?? [],
                    'subtotal' => $menuItem->price * $details['quantity']
                ];
                $total += $menuItem->price * $details['quantity'];
            }
        }

        return view('cart.index', compact('cartItems', 'total'));
    }

    public function add(Request $request)
    {
        $request->validate([
            'menu_item_id' => 'required|exists:menu_items,id',
            'quantity' => 'required|integer|min:1',
            'special_instructions' => 'nullable|string|max:500',
            'modifiers' => 'nullable|array'
        ]);

        $menuItem = MenuItem::findOrFail($request->menu_item_id);
        
        if (!$menuItem->is_available) {
            return response()->json(['error' => 'Item is not available'], 400);
        }

        $cart = Session::get('cart', []);
        $cartKey = $request->menu_item_id . '_' . md5(json_encode($request->modifiers ?? []));

        if (isset($cart[$cartKey])) {
            $cart[$cartKey]['quantity'] += $request->quantity;
        } else {
            $cart[$cartKey] = [
                'menu_item_id' => $request->menu_item_id,
                'quantity' => $request->quantity,
                'special_instructions' => $request->special_instructions,
                'modifiers' => $request->modifiers ?? []
            ];
        }

        Session::put('cart', $cart);

        return response()->json([
            'success' => true,
            'message' => 'Item added to cart',
            'cart_count' => $this->getCartCount()
        ]);
    }

    public function update(Request $request)
    {
        $request->validate([
            'cart_key' => 'required|string',
            'quantity' => 'required|integer|min:0'
        ]);

        $cart = Session::get('cart', []);

        if ($request->quantity == 0) {
            unset($cart[$request->cart_key]);
        } else {
            if (isset($cart[$request->cart_key])) {
                $cart[$request->cart_key]['quantity'] = $request->quantity;
            }
        }

        Session::put('cart', $cart);

        return response()->json([
            'success' => true,
            'cart_count' => $this->getCartCount()
        ]);
    }

    public function remove(Request $request)
    {
        $request->validate([
            'cart_key' => 'required|string'
        ]);

        $cart = Session::get('cart', []);
        unset($cart[$request->cart_key]);
        Session::put('cart', $cart);

        return response()->json([
            'success' => true,
            'cart_count' => $this->getCartCount()
        ]);
    }

    public function clear()
    {
        Session::forget('cart');
        return response()->json(['success' => true]);
    }

    private function getCartCount()
    {
        $cart = Session::get('cart', []);
        return array_sum(array_column($cart, 'quantity'));
    }
}
