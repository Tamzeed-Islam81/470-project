@extends('layouts.app')

@section('title', 'Order Confirmation - FoodHub')

@section('content')
<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card">
                <div class="card-header bg-success text-white">
                    <h3 class="mb-0">
                        <i class="fas fa-check-circle me-2"></i>Order Confirmed!
                    </h3>
                </div>
                <div class="card-body">
                    <div class="row mb-4">
                        <div class="col-md-6">
                            <h5>Order Details</h5>
                            <p><strong>Order Number:</strong> {{ $order->order_number }}</p>
                            <p><strong>Order Date:</strong> {{ $order->created_at->format('M d, Y \a\t g:i A') }}</p>
                            <p><strong>Status:</strong> 
                                <span class="badge status-badge status-{{ $order->status }}">
                                    {{ ucfirst(str_replace('_', ' ', $order->status)) }}
                                </span>
                            </p>
                        </div>
                        <div class="col-md-6">
                            <h5>Customer Information</h5>
                            <p><strong>Name:</strong> {{ $order->customer_name }}</p>
                            <p><strong>Email:</strong> {{ $order->customer_email }}</p>
                            <p><strong>Phone:</strong> {{ $order->customer_phone }}</p>
                        </div>
                    </div>
                    
                    <div class="row mb-4">
                        <div class="col-12">
                            <h5>Delivery Information</h5>
                            <p><strong>Type:</strong> {{ ucfirst($order->order_type) }}</p>
                            @if($order->order_type === 'delivery')
                                <p><strong>Address:</strong> {{ $order->delivery_address }}</p>
                            @endif
                            @if($order->special_instructions)
                                <p><strong>Special Instructions:</strong> {{ $order->special_instructions }}</p>
                            @endif
                        </div>
                    </div>
                    
                    <div class="row mb-4">
                        <div class="col-12">
                            <h5>Order Items</h5>
                            <div class="table-responsive">
                                <table class="table table-bordered">
                                    <thead>
                                        <tr>
                                            <th>Item</th>
                                            <th>Price</th>
                                            <th>Qty</th>
                                            <th>Total</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($order->orderItems as $item)
                                            <tr>
                                                <td>
                                                    <strong>{{ $item->item_name }}</strong>
                                                    @if($item->special_instructions)
                                                        <br><small class="text-info">
                                                            <i class="fas fa-sticky-note me-1"></i>
                                                            {{ $item->special_instructions }}
                                                        </small>
                                                    @endif
                                                </td>
                                                <td>${{ number_format($item->item_price, 2) }}</td>
                                                <td>{{ $item->quantity }}</td>
                                                <td>${{ number_format($item->total_price, 2) }}</td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                    
                    <div class="row mb-4">
                        <div class="col-md-6 offset-md-6">
                            <div class="card bg-light">
                                <div class="card-body">
                                    <h6>Order Summary</h6>
                                    <div class="d-flex justify-content-between mb-2">
                                        <span>Subtotal:</span>
                                        <span>${{ number_format($order->subtotal, 2) }}</span>
                                    </div>
                                    <div class="d-flex justify-content-between mb-2">
                                        <span>Delivery Fee:</span>
                                        <span>${{ number_format($order->delivery_fee, 2) }}</span>
                                    </div>
                                    <div class="d-flex justify-content-between mb-2">
                                        <span>Tax:</span>
                                        <span>${{ number_format($order->tax_amount, 2) }}</span>
                                    </div>
                                    <hr>
                                    <div class="d-flex justify-content-between fw-bold">
                                        <span>Total:</span>
                                        <span>${{ number_format($order->total_amount, 2) }}</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-12">
                            <h5>Payment Information</h5>
                            <p><strong>Payment Method:</strong> 
                                @if($order->payment_method === 'cod')
                                    <i class="fas fa-money-bill-wave me-1"></i>Cash on Delivery
                                @else
                                    <i class="fas fa-credit-card me-1"></i>Online Payment
                                @endif
                            </p>
                            <p><strong>Payment Status:</strong> 
                                <span class="badge bg-{{ $order->payment_status === 'paid' ? 'success' : 'warning' }}">
                                    {{ ucfirst($order->payment_status) }}
                                </span>
                            </p>
                        </div>
                    </div>
                    
                    <hr>
                    
                    <div class="row">
                        <div class="col-12 text-center">
                            <h5>What's Next?</h5>
                            <p class="text-muted">
                                @if($order->status === 'pending')
                                    Your order has been received and is being processed. We'll notify you once it's accepted.
                                @elseif($order->status === 'accepted')
                                    Your order has been accepted and is being prepared. Estimated preparation time: 15-30 minutes.
                                @elseif($order->status === 'preparing')
                                    Your order is being prepared in our kitchen. It will be ready soon!
                                @elseif($order->status === 'ready')
                                    Your order is ready for pickup!
                                @elseif($order->status === 'out_for_delivery')
                                    Your order is out for delivery. You should receive it shortly!
                                @elseif($order->status === 'delivered')
                                    Your order has been delivered. Thank you for choosing FoodHub!
                                @endif
                            </p>
                            
                            <div class="d-grid gap-2 d-md-flex justify-content-md-center mt-4">
                                <a href="{{ route('orders.track') }}" class="btn btn-outline-primary">
                                    <i class="fas fa-search me-2"></i>Track Another Order
                                </a>
                                <a href="{{ route('menu.index') }}" class="btn btn-primary">
                                    <i class="fas fa-utensils me-2"></i>Order Again
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
