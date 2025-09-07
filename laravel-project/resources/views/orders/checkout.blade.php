@extends('layouts.app')

@section('title', 'Checkout - FoodHub')

@section('content')
<div class="container py-4">
    <div class="row">
        <div class="col-12">
            <h1 class="h2 mb-4">
                <i class="fas fa-credit-card me-2"></i>Checkout
            </h1>
        </div>
    </div>

    <form action="{{ route('orders.store') }}" method="POST" id="checkoutForm">
        @csrf
        
        <div class="row">
            <div class="col-lg-8">
                <div class="card mb-4">
                    <div class="card-header">
                        <h5 class="mb-0">Order Details</h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="customer_name" class="form-label">Full Name *</label>
                                <input type="text" class="form-control @error('customer_name') is-invalid @enderror" 
                                       id="customer_name" name="customer_name" 
                                       value="{{ old('customer_name', auth()->user()->name ?? '') }}" required>
                                @error('customer_name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            <div class="col-md-6 mb-3">
                                <label for="customer_email" class="form-label">Email *</label>
                                <input type="email" class="form-control @error('customer_email') is-invalid @enderror" 
                                       id="customer_email" name="customer_email" 
                                       value="{{ old('customer_email', auth()->user()->email ?? '') }}" required>
                                @error('customer_email')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="customer_phone" class="form-label">Phone Number *</label>
                                <input type="tel" class="form-control @error('customer_phone') is-invalid @enderror" 
                                       id="customer_phone" name="customer_phone" 
                                       value="{{ old('customer_phone') }}" required>
                                @error('customer_phone')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            <div class="col-md-6 mb-3">
                                <label for="order_type" class="form-label">Order Type *</label>
                                <select class="form-select @error('order_type') is-invalid @enderror" 
                                        id="order_type" name="order_type" required onchange="toggleDeliveryAddress()">
                                    <option value="delivery" {{ old('order_type', 'delivery') == 'delivery' ? 'selected' : '' }}>Delivery</option>
                                    <option value="pickup" {{ old('order_type') == 'pickup' ? 'selected' : '' }}>Pickup</option>
                                </select>
                                @error('order_type')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        
                        <div class="mb-3" id="delivery_address_field">
                            <label for="delivery_address" class="form-label">Delivery Address *</label>
                            <textarea class="form-control @error('delivery_address') is-invalid @enderror" 
                                      id="delivery_address" name="delivery_address" rows="3" 
                                      placeholder="Enter your full delivery address" required>{{ old('delivery_address') }}</textarea>
                            @error('delivery_address')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="mb-3">
                            <label for="special_instructions" class="form-label">Special Instructions</label>
                            <textarea class="form-control @error('special_instructions') is-invalid @enderror" 
                                      id="special_instructions" name="special_instructions" rows="3" 
                                      placeholder="Any special requests for your order?">{{ old('special_instructions') }}</textarea>
                            @error('special_instructions')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>
                
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0">Payment Method</h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="payment_method" 
                                           id="payment_cod" value="cod" 
                                           {{ old('payment_method', 'cod') == 'cod' ? 'checked' : '' }}>
                                    <label class="form-check-label" for="payment_cod">
                                        <i class="fas fa-money-bill-wave me-2"></i>Cash on Delivery
                                    </label>
                                </div>
                            </div>
                            
                            <div class="col-md-6 mb-3">
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="payment_method" 
                                           id="payment_online" value="online" 
                                           {{ old('payment_method') == 'online' ? 'checked' : '' }}>
                                    <label class="form-check-label" for="payment_online">
                                        <i class="fas fa-credit-card me-2"></i>Online Payment
                                    </label>
                                </div>
                            </div>
                        </div>
                        
                        <div id="online_payment_info" style="display: none;">
                            <div class="alert alert-info">
                                <i class="fas fa-info-circle me-2"></i>
                                Online payment will be processed securely. You will be redirected to our payment gateway.
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="col-lg-4">
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0">Order Summary</h5>
                    </div>
                    <div class="card-body">
                        @foreach($cartItems as $cartItem)
                            <div class="d-flex justify-content-between mb-2">
                                <div>
                                    <span class="fw-bold">{{ $cartItem['item']->name }}</span>
                                    <small class="text-muted d-block">Qty: {{ $cartItem['quantity'] }}</small>
                                </div>
                                <span>${{ number_format($cartItem['subtotal'], 2) }}</span>
                            </div>
                        @endforeach
                        
                        <hr>
                        
                        <div class="d-flex justify-content-between mb-2">
                            <span>Subtotal:</span>
                            <span>${{ number_format($subtotal, 2) }}</span>
                        </div>
                        
                        <div class="d-flex justify-content-between mb-2">
                            <span>Delivery Fee:</span>
                            <span id="delivery_fee_display">${{ number_format($deliveryFee, 2) }}</span>
                        </div>
                        
                        <div class="d-flex justify-content-between mb-2">
                            <span>Tax (8%):</span>
                            <span>${{ number_format($taxAmount, 2) }}</span>
                        </div>
                        
                        <hr>
                        
                        <div class="d-flex justify-content-between fw-bold h5">
                            <span>Total:</span>
                            <span id="total_display">${{ number_format($total, 2) }}</span>
                        </div>
                        
                        <div class="d-grid mt-4">
                            <button type="submit" class="btn btn-primary btn-lg">
                                <i class="fas fa-check me-2"></i>Place Order
                            </button>
                        </div>
                        
                        <div class="text-center mt-3">
                            <small class="text-muted">
                                <i class="fas fa-lock me-1"></i>
                                Your order is secure and encrypted
                            </small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>
@endsection

@push('scripts')
<script>
    function toggleDeliveryAddress() {
        const orderType = document.getElementById('order_type').value;
        const deliveryField = document.getElementById('delivery_address_field');
        const deliveryFeeDisplay = document.getElementById('delivery_fee_display');
        const totalDisplay = document.getElementById('total_display');
        
        if (orderType === 'pickup') {
            deliveryField.style.display = 'none';
            document.getElementById('delivery_address').required = false;
            deliveryFeeDisplay.textContent = '$0.00';
            // Recalculate total without delivery fee
            const subtotal = {{ $subtotal }};
            const taxAmount = {{ $taxAmount }};
            const newTotal = subtotal + taxAmount;
            totalDisplay.textContent = '$' + newTotal.toFixed(2);
        } else {
            deliveryField.style.display = 'block';
            document.getElementById('delivery_address').required = true;
            deliveryFeeDisplay.textContent = '${{ number_format($deliveryFee, 2) }}';
            totalDisplay.textContent = '${{ number_format($total, 2) }}';
        }
    }

    // Toggle online payment info
    document.querySelectorAll('input[name="payment_method"]').forEach(function(radio) {
        radio.addEventListener('change', function() {
            const onlineInfo = document.getElementById('online_payment_info');
            if (this.value === 'online') {
                onlineInfo.style.display = 'block';
            } else {
                onlineInfo.style.display = 'none';
            }
        });
    });

    // Initialize on page load
    document.addEventListener('DOMContentLoaded', function() {
        toggleDeliveryAddress();
        
        // Trigger payment method change event
        const selectedPayment = document.querySelector('input[name="payment_method"]:checked');
        if (selectedPayment) {
            selectedPayment.dispatchEvent(new Event('change'));
        }
    });

    // Form submission
    document.getElementById('checkoutForm').addEventListener('submit', function(e) {
        const submitBtn = this.querySelector('button[type="submit"]');
        submitBtn.disabled = true;
        submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Processing...';
    });
</script>
@endpush
