<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\MenuItem;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    public function checkout()
    {
        $cart = Session::get('cart', []);
        
        if (empty($cart)) {
            return redirect()->route('menu.index')->with('error', 'Your cart is empty');
        }

        $cartItems = [];
        $subtotal = 0;

        foreach ($cart as $cartKey => $details) {
            $menuItem = MenuItem::find($details['menu_item_id']);
            if ($menuItem && $menuItem->is_available) {
                $itemTotal = $menuItem->price * $details['quantity'];
                $cartItems[] = [
                    'cart_key' => $cartKey,
                    'item' => $menuItem,
                    'quantity' => $details['quantity'],
                    'special_instructions' => $details['special_instructions'] ?? '',
                    'modifiers' => $details['modifiers'] ?? [],
                    'subtotal' => $itemTotal
                ];
                $subtotal += $itemTotal;
            }
        }

        $deliveryFee = 2.99; // Fixed delivery fee
        $taxRate = 0.08; // 8% tax
        $taxAmount = $subtotal * $taxRate;
        $total = $subtotal + $deliveryFee + $taxAmount;

        return view('orders.checkout', compact('cartItems', 'subtotal', 'deliveryFee', 'taxAmount', 'total'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'customer_name' => 'required|string|max:255',
            'customer_email' => 'required|email|max:255',
            'customer_phone' => 'required|string|max:20',
            'delivery_address' => 'required|string|max:500',
            'order_type' => 'required|in:delivery,pickup',
            'payment_method' => 'required|in:cod,online',
            'special_instructions' => 'nullable|string|max:500'
        ]);

        $cart = Session::get('cart', []);
        
        if (empty($cart)) {
            return redirect()->route('menu.index')->with('error', 'Your cart is empty');
        }

        DB::beginTransaction();
        
        try {
            // Calculate totals
            $subtotal = 0;
            $cartItems = [];
            
            foreach ($cart as $cartKey => $details) {
                $menuItem = MenuItem::find($details['menu_item_id']);
                if ($menuItem && $menuItem->is_available) {
                    $itemTotal = $menuItem->price * $details['quantity'];
                    $cartItems[] = [
                        'menu_item' => $menuItem,
                        'quantity' => $details['quantity'],
                        'special_instructions' => $details['special_instructions'] ?? '',
                        'modifiers' => $details['modifiers'] ?? [],
                        'subtotal' => $itemTotal
                    ];
                    $subtotal += $itemTotal;
                }
            }

            $deliveryFee = $request->order_type === 'delivery' ? 2.99 : 0;
            $taxRate = 0.08;
            $taxAmount = $subtotal * $taxRate;
            $total = $subtotal + $deliveryFee + $taxAmount;

            // Create order
            $order = Order::create([
                'user_id' => auth()->id(),
                'customer_name' => $request->customer_name,
                'customer_email' => $request->customer_email,
                'customer_phone' => $request->customer_phone,
                'delivery_address' => $request->delivery_address,
                'order_type' => $request->order_type,
                'payment_method' => $request->payment_method,
                'subtotal' => $subtotal,
                'delivery_fee' => $deliveryFee,
                'tax_amount' => $taxAmount,
                'total_amount' => $total,
                'special_instructions' => $request->special_instructions,
                'status' => 'pending'
            ]);

            // Create order items
            foreach ($cartItems as $cartItem) {
                OrderItem::create([
                    'order_id' => $order->id,
                    'menu_item_id' => $cartItem['menu_item']->id,
                    'item_name' => $cartItem['menu_item']->name,
                    'item_price' => $cartItem['menu_item']->price,
                    'quantity' => $cartItem['quantity'],
                    'total_price' => $cartItem['subtotal'],
                    'special_instructions' => $cartItem['special_instructions'],
                    'modifiers' => $cartItem['modifiers']
                ]);
            }

            DB::commit();
            
            // Clear cart
            Session::forget('cart');

            return redirect()->route('orders.show', $order->id)
                ->with('success', 'Order placed successfully!');

        } catch (\Exception $e) {
            DB::rollback();
            return redirect()->back()
                ->with('error', 'Failed to place order. Please try again.')
                ->withInput();
        }
    }

    public function show(Order $order)
    {
        $order->load('orderItems.menuItem');
        return view('orders.show', compact('order'));
    }

    public function track(Request $request)
    {
        $orderNumber = $request->get('order_number');
        $order = null;

        if ($orderNumber) {
            $order = Order::where('order_number', $orderNumber)
                ->orWhere('id', $orderNumber)
                ->with('orderItems.menuItem')
                ->first();
        }

        return view('orders.track', compact('order', 'orderNumber'));
    }
}
