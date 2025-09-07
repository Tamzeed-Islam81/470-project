@extends('layouts.app')

@section('title', 'Track Order - FoodHub')

@section('content')
<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card">
                <div class="card-header">
                    <h3 class="mb-0">
                        <i class="fas fa-search me-2"></i>Track Your Order
                    </h3>
                </div>
                <div class="card-body">
                    <form method="GET" action="{{ route('orders.track') }}" class="mb-4">
                        <div class="row">
                            <div class="col-md-8">
                                <input type="text" class="form-control" name="order_number" 
                                       placeholder="Enter your order number (e.g., ORD-ABC12345)" 
                                       value="{{ $orderNumber }}" required>
                            </div>
                            <div class="col-md-4">
                                <button type="submit" class="btn btn-primary w-100">
                                    <i class="fas fa-search me-2"></i>Track Order
                                </button>
                            </div>
                        </div>
                    </form>
                    
                    @if($order)
                        <div class="alert alert-success">
                            <i class="fas fa-check-circle me-2"></i>
                            Order found! Here are the details:
                        </div>
                        
                        <!-- Order Status Timeline -->
                        <div class="mb-4">
                            <h5>Order Status</h5>
                            <div class="timeline">
                                @php
                                    $statuses = [
                                        'pending' => ['icon' => 'clock', 'label' => 'Order Placed', 'color' => 'primary'],
                                        'accepted' => ['icon' => 'check', 'label' => 'Order Accepted', 'color' => 'info'],
                                        'preparing' => ['icon' => 'utensils', 'label' => 'Preparing', 'color' => 'warning'],
                                        'ready' => ['icon' => 'check-circle', 'label' => 'Ready', 'color' => 'success'],
                                        'out_for_delivery' => ['icon' => 'truck', 'label' => 'Out for Delivery', 'color' => 'primary'],
                                        'delivered' => ['icon' => 'home', 'label' => 'Delivered', 'color' => 'success'],
                                        'cancelled' => ['icon' => 'times', 'label' => 'Cancelled', 'color' => 'danger']
                                    ];
                                    
                                    $currentStatusIndex = array_search($order->status, array_keys($statuses));
                                @endphp
                                
                                @foreach($statuses as $status => $info)
                                    <div class="timeline-item {{ $currentStatusIndex >= array_search($status, array_keys($statuses)) ? 'active' : '' }}">
                                        <div class="timeline-marker bg-{{ $info['color'] }}">
                                            <i class="fas fa-{{ $info['icon'] }}"></i>
                                        </div>
                                        <div class="timeline-content">
                                            <h6 class="mb-1">{{ $info['label'] }}</h6>
                                            @if($status === $order->status)
                                                <small class="text-{{ $info['color'] }}">Current Status</small>
                                            @endif
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                        
                        <!-- Order Details -->
                        <div class="row mb-4">
                            <div class="col-md-6">
                                <h5>Order Information</h5>
                                <p><strong>Order Number:</strong> {{ $order->order_number }}</p>
                                <p><strong>Order Date:</strong> {{ $order->created_at->format('M d, Y \a\t g:i A') }}</p>
                                <p><strong>Order Type:</strong> {{ ucfirst($order->order_type) }}</p>
                                <p><strong>Total Amount:</strong> ${{ number_format($order->total_amount, 2) }}</p>
                            </div>
                            <div class="col-md-6">
                                <h5>Customer Information</h5>
                                <p><strong>Name:</strong> {{ $order->customer_name }}</p>
                                <p><strong>Phone:</strong> {{ $order->customer_phone }}</p>
                                @if($order->order_type === 'delivery')
                                    <p><strong>Delivery Address:</strong> {{ $order->delivery_address }}</p>
                                @endif
                            </div>
                        </div>
                        
                        <!-- Order Items -->
                        <div class="mb-4">
                            <h5>Order Items</h5>
                            <div class="table-responsive">
                                <table class="table table-bordered">
                                    <thead>
                                        <tr>
                                            <th>Item</th>
                                            <th>Quantity</th>
                                            <th>Price</th>
                                            <th>Total</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($order->orderItems as $item)
                                            <tr>
                                                <td>
                                                    {{ $item->item_name }}
                                                    @if($item->special_instructions)
                                                        <br><small class="text-info">
                                                            <i class="fas fa-sticky-note me-1"></i>
                                                            {{ $item->special_instructions }}
                                                        </small>
                                                    @endif
                                                </td>
                                                <td>{{ $item->quantity }}</td>
                                                <td>${{ number_format($item->item_price, 2) }}</td>
                                                <td>${{ number_format($item->total_price, 2) }}</td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                        
                        <!-- Estimated Time -->
                        @if($order->status !== 'delivered' && $order->status !== 'cancelled')
                            <div class="alert alert-info">
                                <i class="fas fa-clock me-2"></i>
                                <strong>Estimated Time:</strong>
                                @if($order->status === 'pending')
                                    Your order is being processed. We'll notify you once it's accepted.
                                @elseif($order->status === 'accepted')
                                    Estimated preparation time: 15-30 minutes.
                                @elseif($order->status === 'preparing')
                                    Your order is being prepared. It will be ready in 10-20 minutes.
                                @elseif($order->status === 'ready')
                                    Your order is ready for pickup!
                                @elseif($order->status === 'out_for_delivery')
                                    Your order is on its way! Estimated delivery time: 15-30 minutes.
                                @endif
                            </div>
                        @endif
                        
                    @elseif($orderNumber)
                        <div class="alert alert-warning">
                            <i class="fas fa-exclamation-triangle me-2"></i>
                            No order found with the number "{{ $orderNumber }}". Please check your order number and try again.
                        </div>
                    @else
                        <div class="text-center text-muted">
                            <i class="fas fa-search fa-3x mb-3"></i>
                            <p>Enter your order number above to track your order status.</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.timeline {
    position: relative;
    padding-left: 30px;
}

.timeline::before {
    content: '';
    position: absolute;
    left: 15px;
    top: 0;
    bottom: 0;
    width: 2px;
    background-color: #dee2e6;
}

.timeline-item {
    position: relative;
    margin-bottom: 20px;
}

.timeline-item.active .timeline-marker {
    background-color: #28a745 !important;
}

.timeline-marker {
    position: absolute;
    left: -22px;
    top: 0;
    width: 30px;
    height: 30px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-size: 12px;
    background-color: #6c757d;
}

.timeline-content {
    padding-left: 20px;
}
</style>
@endsection
