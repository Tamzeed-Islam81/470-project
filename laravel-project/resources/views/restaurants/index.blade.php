@extends('layouts.app')

@section('title', 'Restaurants - FoodHub')

@section('content')
<div class="container py-4">
    <!-- Hero Section -->
    <div class="row mb-5">
        <div class="col-12 text-center">
            <h1 class="display-4 fw-bold text-primary">Choose Your Restaurant</h1>
            <p class="lead">Discover amazing restaurants and order your favorite food</p>
        </div>
    </div>

    <!-- Search Bar -->
    <div class="row mb-4">
        <div class="col-lg-6 mx-auto">
            <form method="GET" action="{{ route('restaurants.index') }}">
                <div class="input-group">
                    <input type="text" class="form-control form-control-lg" 
                           name="search" placeholder="Search restaurants..." 
                           value="{{ request('search') }}">
                    <button class="btn btn-primary btn-lg" type="submit">
                        <i class="fas fa-search"></i>
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Restaurants Grid -->
    @if($restaurants->count() > 0)
        <div class="row">
            @foreach($restaurants as $restaurant)
                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="card restaurant-card h-100">
                        @if($restaurant->cover_image)
                            <img src="{{ asset('storage/' . $restaurant->cover_image) }}" 
                                 class="card-img-top restaurant-image" alt="{{ $restaurant->name }}">
                        @else
                            <div class="restaurant-image bg-light d-flex align-items-center justify-content-center">
                                <i class="fas fa-utensils fa-3x text-muted"></i>
                            </div>
                        @endif
                        
                        <div class="card-body d-flex flex-column">
                            <h5 class="card-title">{{ $restaurant->name }}</h5>
                            <p class="card-text text-muted flex-grow-1">
                                {{ Str::limit($restaurant->description, 100) }}
                            </p>
                            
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
                                        <small class="text-muted d-block">Delivery Time</small>
                                        <strong>{{ $restaurant->estimated_delivery_time }} min</strong>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="d-grid gap-2">
                                <a href="{{ route('restaurants.show', $restaurant) }}" 
                                   class="btn btn-outline-primary">
                                    <i class="fas fa-eye me-2"></i>View Details
                                </a>
                                <a href="{{ route('restaurants.menu', $restaurant) }}" 
                                   class="btn btn-primary">
                                    <i class="fas fa-utensils me-2"></i>View Menu
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <!-- Pagination -->
        <div class="d-flex justify-content-center mt-4">
            {{ $restaurants->links() }}
        </div>
    @else
        <div class="row">
            <div class="col-12 text-center">
                <div class="card">
                    <div class="card-body py-5">
                        <i class="fas fa-utensils fa-4x text-muted mb-4"></i>
                        <h3 class="text-muted">No restaurants found</h3>
                        <p class="text-muted mb-4">
                            @if(request('search'))
                                No restaurants match your search criteria.
                            @else
                                No restaurants are available at the moment.
                            @endif
                        </p>
                        @if(request('search'))
                            <a href="{{ route('restaurants.index') }}" class="btn btn-primary">
                                <i class="fas fa-arrow-left me-2"></i>View All Restaurants
                            </a>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>

<style>
.restaurant-card {
    transition: transform 0.2s, box-shadow 0.2s;
}

.restaurant-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 8px 25px rgba(0,0,0,0.15);
}

.restaurant-image {
    height: 200px;
    object-fit: cover;
}

@media (max-width: 768px) {
    .restaurant-image {
        height: 150px;
    }
}
</style>
@endsection
