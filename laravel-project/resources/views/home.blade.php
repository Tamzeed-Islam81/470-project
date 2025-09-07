@extends('layouts.app')

@section('title', 'FoodHub - Order Food Online')

@section('content')
<div class="container py-4">
    <!-- Hero Section -->
    <div class="row mb-5">
        <div class="col-12 text-center">
            <h1 class="display-4 fw-bold text-primary mb-3">Welcome to FoodHub</h1>
            <p class="lead mb-4">Discover amazing restaurants and order your favorite food delivered to your door</p>
            <a href="{{ route('restaurants.index') }}" class="btn btn-primary btn-lg">
                <i class="fas fa-utensils me-2"></i>Browse All Restaurants
            </a>
        </div>
    </div>

    <!-- Featured Restaurants -->
    <div class="row mb-5">
        <div class="col-12">
            <h2 class="h3 mb-4 text-center">
                <i class="fas fa-star me-2 text-warning"></i>Featured Restaurants
            </h2>
        </div>
    </div>

    @if($restaurants->count() > 0)
        <div class="row">
            @foreach($restaurants as $restaurant)
                <div class="col-lg-6 col-xl-3 mb-4">
                    <div class="card restaurant-card h-100">
                        <div class="card-header bg-primary text-white">
                            <h5 class="card-title mb-0">
                                <i class="fas fa-store me-2"></i>{{ $restaurant->name }}
                            </h5>
                        </div>
                        
                        <div class="card-body d-flex flex-column">
                            <p class="card-text text-muted mb-3">
                                {{ Str::limit($restaurant->description, 80) }}
                            </p>
                            
                            <!-- Restaurant Info -->
                            <div class="restaurant-info mb-3">
                                <div class="row text-center">
                                    <div class="col-4">
                                        <small class="text-muted d-block">Delivery Fee</small>
                                        <strong class="text-primary">${{ number_format($restaurant->delivery_fee, 2) }}</strong>
                                    </div>
                                    <div class="col-4">
                                        <small class="text-muted d-block">Min Order</small>
                                        <strong>${{ number_format($restaurant->min_order_amount, 2) }}</strong>
                                    </div>
                                    <div class="col-4">
                                        <small class="text-muted d-block">Time</small>
                                        <strong>{{ $restaurant->estimated_delivery_time }} min</strong>
                                    </div>
                                </div>
                            </div>

                            <!-- Featured Menu Items -->
                            <div class="featured-items mb-3">
                                <h6 class="text-secondary mb-2">
                                    <i class="fas fa-star me-1 text-warning"></i>Featured Items
                                </h6>
                                
                                @php
                                    $featuredItems = $restaurant->categories->flatMap->menuItems->where('is_featured', true)->take(2);
                                @endphp
                                
                                @if($featuredItems->count() > 0)
                                    @foreach($featuredItems as $item)
                                        <div class="featured-item d-flex justify-content-between align-items-center mb-2 p-2 bg-light rounded">
                                            <div class="flex-grow-1">
                                                <h6 class="mb-1">{{ $item->name }}</h6>
                                                <small class="text-muted">{{ Str::limit($item->description, 40) }}</small>
                                            </div>
                                            <div class="text-end">
                                                <span class="text-primary fw-bold">${{ number_format($item->price, 2) }}</span>
                                                <small class="text-muted d-block">{{ $item->prep_time }} min</small>
                                            </div>
                                        </div>
                                    @endforeach
                                @else
                                    <p class="text-muted small">No featured items available</p>
                                @endif
                            </div>
                            
                            <!-- Action Buttons -->
                            <div class="d-grid gap-2 mt-auto">
                                <a href="{{ route('restaurants.show', $restaurant) }}" 
                                   class="btn btn-outline-primary btn-sm">
                                    <i class="fas fa-eye me-1"></i>View Details
                                </a>
                                <a href="{{ route('restaurants.menu', $restaurant) }}" 
                                   class="btn btn-primary btn-sm">
                                    <i class="fas fa-utensils me-1"></i>Order Now
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <!-- View All Restaurants Button -->
        <div class="row">
            <div class="col-12 text-center mt-4">
                <a href="{{ route('restaurants.index') }}" class="btn btn-outline-primary btn-lg">
                    <i class="fas fa-utensils me-2"></i>View All Restaurants
                </a>
            </div>
        </div>
    @else
        <div class="row">
            <div class="col-12 text-center">
                <div class="card">
                    <div class="card-body py-5">
                        <i class="fas fa-utensils fa-4x text-muted mb-4"></i>
                        <h3 class="text-muted">No restaurants available</h3>
                        <p class="text-muted mb-4">We're working on adding more restaurants. Please check back later!</p>
                        <a href="{{ route('restaurants.index') }}" class="btn btn-primary">
                            <i class="fas fa-utensils me-2"></i>Browse Restaurants
                        </a>
                    </div>
                </div>
            </div>
        </div>
    @endif

    <!-- Features Section -->
    <div class="row mt-5">
        <div class="col-12">
            <h2 class="h3 mb-4 text-center">Why Choose FoodHub?</h2>
        </div>
    </div>

    <div class="row">
        <div class="col-md-4 mb-4">
            <div class="card text-center h-100">
                <div class="card-body">
                    <i class="fas fa-shipping-fast fa-3x text-primary mb-3"></i>
                    <h5 class="card-title">Fast Delivery</h5>
                    <p class="card-text">Get your food delivered quickly with our reliable delivery service.</p>
                </div>
            </div>
        </div>
        
        <div class="col-md-4 mb-4">
            <div class="card text-center h-100">
                <div class="card-body">
                    <i class="fas fa-utensils fa-3x text-primary mb-3"></i>
                    <h5 class="card-title">Fresh Food</h5>
                    <p class="card-text">Enjoy fresh, high-quality food from the best restaurants in town.</p>
                </div>
            </div>
        </div>
        
        <div class="col-md-4 mb-4">
            <div class="card text-center h-100">
                <div class="card-body">
                    <i class="fas fa-credit-card fa-3x text-primary mb-3"></i>
                    <h5 class="card-title">Easy Payment</h5>
                    <p class="card-text">Pay securely online or with cash on delivery - your choice!</p>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.restaurant-card {
    transition: transform 0.2s, box-shadow 0.2s;
    border: none;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
}

.restaurant-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 8px 25px rgba(0,0,0,0.15);
}

.featured-item {
    transition: background-color 0.2s;
}

.featured-item:hover {
    background-color: #e9ecef !important;
}

.restaurant-info {
    border-top: 1px solid #dee2e6;
    border-bottom: 1px solid #dee2e6;
    padding: 0.75rem 0;
}

@media (max-width: 768px) {
    .display-4 {
        font-size: 2rem;
    }
    
    .lead {
        font-size: 1rem;
    }
}
</style>
@endsection