@extends('layouts.app')

@section('title', 'Shopping Cart - FoodHub')

@section('content')
<div class="container py-4">
    <div class="row">
        <div class="col-12">
            <h1 class="h2 mb-4">
                <i class="fas fa-shopping-cart me-2"></i>Shopping Cart
            </h1>
        </div>
    </div>

    @if(count($cartItems) > 0)
        <div class="row">
            <div class="col-lg-8">
                <div class="card">
                    <div class="card-body">
                        @foreach($cartItems as $cartKey => $cartItem)
                            <div class="row align-items-center mb-3 pb-3 border-bottom" id="cart-item-{{ $cartKey }}">
                                <div class="col-md-2">
                                    @if($cartItem['item']->image)
                                        <img src="{{ asset('storage/' . $cartItem['item']->image) }}" class="img-fluid rounded" alt="{{ $cartItem['item']->name }}">
                                    @else
                                        <div class="bg-light rounded d-flex align-items-center justify-content-center" style="height: 80px;">
                                            <i class="fas fa-image text-muted"></i>
                                        </div>
                                    @endif
                                </div>
                                
                                <div class="col-md-4">
                                    <h6 class="mb-1">{{ $cartItem['item']->name }}</h6>
                                    <p class="text-muted small mb-0">${{ number_format($cartItem['item']->price, 2) }} each</p>
                                    @if($cartItem['special_instructions'])
                                        <p class="text-info small mb-0">
                                            <i class="fas fa-sticky-note me-1"></i>
                                            {{ $cartItem['special_instructions'] }}
                                        </p>
                                    @endif
                                </div>
                                
                                <div class="col-md-3">
                                    <div class="input-group" style="width: 120px;">
                                        <button type="button" class="btn btn-outline-secondary btn-sm" onclick="updateCartItem('{{ $cartKey }}', {{ $cartItem['quantity'] - 1 }})">-</button>
                                        <input type="number" class="form-control text-center" value="{{ $cartItem['quantity'] }}" min="1" onchange="updateCartItem('{{ $cartKey }}', this.value)">
                                        <button type="button" class="btn btn-outline-secondary btn-sm" onclick="updateCartItem('{{ $cartKey }}', {{ $cartItem['quantity'] + 1 }})">+</button>
                                    </div>
                                </div>
                                
                                <div class="col-md-2">
                                    <span class="fw-bold">${{ number_format($cartItem['subtotal'], 2) }}</span>
                                </div>
                                
                                <div class="col-md-1">
                                    <button type="button" class="btn btn-outline-danger btn-sm" onclick="removeCartItem('{{ $cartKey }}')">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
            
            <div class="col-lg-4">
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0">Order Summary</h5>
                    </div>
                    <div class="card-body">
                        <div class="d-flex justify-content-between mb-2">
                            <span>Subtotal:</span>
                            <span>${{ number_format($total, 2) }}</span>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span>Delivery Fee:</span>
                            <span>$2.99</span>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span>Tax (8%):</span>
                            <span>${{ number_format($total * 0.08, 2) }}</span>
                        </div>
                        <hr>
                        <div class="d-flex justify-content-between fw-bold">
                            <span>Total:</span>
                            <span>${{ number_format($total + 2.99 + ($total * 0.08), 2) }}</span>
                        </div>
                        
                        <div class="d-grid gap-2 mt-4">
                            <a href="{{ route('orders.checkout') }}" class="btn btn-primary btn-lg">
                                <i class="fas fa-credit-card me-2"></i>Proceed to Checkout
                            </a>
                            <a href="{{ route('menu.index') }}" class="btn btn-outline-secondary">
                                <i class="fas fa-arrow-left me-2"></i>Continue Shopping
                            </a>
                            <button type="button" class="btn btn-outline-danger" onclick="clearCart()">
                                <i class="fas fa-trash me-2"></i>Clear Cart
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @else
        <div class="row">
            <div class="col-12 text-center">
                <div class="card">
                    <div class="card-body py-5">
                        <i class="fas fa-shopping-cart fa-4x text-muted mb-4"></i>
                        <h3 class="text-muted">Your cart is empty</h3>
                        <p class="text-muted mb-4">Looks like you haven't added any items to your cart yet.</p>
                        <a href="{{ route('menu.index') }}" class="btn btn-primary btn-lg">
                            <i class="fas fa-utensils me-2"></i>Browse Menu
                        </a>
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>
@endsection

@push('scripts')
<script>
    function updateCartItem(cartKey, quantity) {
        if (quantity < 0) return;
        
        $.post('{{ route("cart.update") }}', {
            cart_key: cartKey,
            quantity: quantity
        }, function(response) {
            if (response.success) {
                location.reload(); // Reload to update totals
            } else {
                showAlert('Failed to update cart item', 'danger');
            }
        }).fail(function() {
            showAlert('Failed to update cart item', 'danger');
        });
    }

    function removeCartItem(cartKey) {
        if (confirm('Are you sure you want to remove this item from your cart?')) {
            $.post('{{ route("cart.remove") }}', {
                cart_key: cartKey
            }, function(response) {
                if (response.success) {
                    $('#cart-item-' + cartKey).fadeOut(300, function() {
                        $(this).remove();
                        if ($('.border-bottom').length === 0) {
                            location.reload();
                        }
                    });
                    $('#cart-count').text(response.cart_count);
                } else {
                    showAlert('Failed to remove cart item', 'danger');
                }
            }).fail(function() {
                showAlert('Failed to remove cart item', 'danger');
            });
        }
    }

    function clearCart() {
        if (confirm('Are you sure you want to clear your entire cart?')) {
            $.post('{{ route("cart.clear") }}', function(response) {
                if (response.success) {
                    location.reload();
                } else {
                    showAlert('Failed to clear cart', 'danger');
                }
            }).fail(function() {
                showAlert('Failed to clear cart', 'danger');
            });
        }
    }
</script>
@endpush
