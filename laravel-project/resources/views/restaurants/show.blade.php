@extends('layouts.app')

@section('title', $restaurant->name . ' - FoodHub')

@section('content')
<div class="container py-4">
    <!-- Restaurant Header -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <div class="row align-items-center">
                        <div class="col-md-8">
                            <h1 class="h2 mb-2">{{ $restaurant->name }}</h1>
                            <p class="text-muted mb-3">{{ $restaurant->description }}</p>
                            
                            <div class="row">
                                <div class="col-md-6">
                                    <p><i class="fas fa-map-marker-alt text-primary me-2"></i>{{ $restaurant->address }}</p>
                                    <p><i class="fas fa-phone text-primary me-2"></i>{{ $restaurant->phone }}</p>
                                </div>
                                <div class="col-md-6">
                                    <p><i class="fas fa-envelope text-primary me-2"></i>{{ $restaurant->email }}</p>
                                    <p><i class="fas fa-clock text-primary me-2"></i>{{ $restaurant->estimated_delivery_time }} min delivery</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4 text-md-end">
                            <div class="restaurant-stats">
                                <div class="row text-center">
                                    <div class="col-4">
                                        <div class="stat-item">
                                            <h5 class="text-primary mb-1">${{ number_format($restaurant->delivery_fee, 2) }}</h5>
                                            <small class="text-muted">Delivery Fee</small>
                                        </div>
                                    </div>
                                    <div class="col-4">
                                        <div class="stat-item">
                                            <h5 class="text-success mb-1">${{ number_format($restaurant->min_order_amount, 2) }}</h5>
                                            <small class="text-muted">Min Order</small>
                                        </div>
                                    </div>
                                    <div class="col-4">
                                        <div class="stat-item">
                                            <h5 class="text-warning mb-1">{{ $restaurant->estimated_delivery_time }}</h5>
                                            <small class="text-muted">Minutes</small>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="d-grid gap-2 d-md-flex justify-content-md-center">
                <a href="{{ route('restaurants.menu', $restaurant) }}" class="btn btn-primary btn-lg">
                    <i class="fas fa-utensils me-2"></i>View Full Menu
                </a>
                <a href="{{ route('restaurants.menu', $restaurant) }}" class="btn btn-outline-primary btn-lg">
                    <i class="fas fa-shopping-cart me-2"></i>Start Ordering
                </a>
            </div>
        </div>
    </div>

    <!-- Featured Menu Items -->
    <div class="row">
        <div class="col-12">
            <h3 class="mb-4">Featured Items</h3>
        </div>
    </div>

    @if($categories->count() > 0)
        <div class="row">
            @foreach($categories->take(6) as $category)
                @foreach($category->availableMenuItems->where('is_featured', true)->take(2) as $menuItem)
                    <div class="col-lg-4 col-md-6 mb-4">
                        <div class="card menu-item-card h-100">
                            @if($menuItem->image)
                                <img src="{{ asset('storage/' . $menuItem->image) }}" 
                                     class="card-img-top menu-item-image" alt="{{ $menuItem->name }}">
                            @else
                                <div class="menu-item-image bg-light d-flex align-items-center justify-content-center">
                                    <i class="fas fa-image fa-3x text-muted"></i>
                                </div>
                            @endif
                            
                            <div class="card-body d-flex flex-column">
                                <h6 class="card-title">{{ $menuItem->name }}</h6>
                                <p class="card-text text-muted small flex-grow-1">
                                    {{ Str::limit($menuItem->description, 80) }}
                                </p>
                                
                                <div class="d-flex justify-content-between align-items-center mt-auto">
                                    <div>
                                        <span class="h6 text-primary">${{ number_format($menuItem->price, 2) }}</span>
                                        <small class="text-muted d-block">{{ $menuItem->prep_time }} min</small>
                                    </div>
                                    <button class="btn btn-primary btn-sm" onclick="showMenuItemModal({{ $menuItem->id }})">
                                        <i class="fas fa-plus"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            @endforeach
        </div>

        <div class="row">
            <div class="col-12 text-center">
                <a href="{{ route('restaurants.menu', $restaurant) }}" class="btn btn-outline-primary">
                    <i class="fas fa-utensils me-2"></i>View All Menu Items
                </a>
            </div>
        </div>
    @else
        <div class="row">
            <div class="col-12 text-center">
                <div class="alert alert-info">
                    <i class="fas fa-info-circle me-2"></i>
                    No menu items available at the moment.
                </div>
            </div>
        </div>
    @endif
</div>

<!-- Menu Item Modal (same as in menu/index.blade.php) -->
<div class="modal fade" id="menuItemModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="menuItemModalTitle">Menu Item</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="row">
                    <div class="col-md-6">
                        <img id="menuItemModalImage" src="" class="img-fluid rounded" alt="">
                    </div>
                    <div class="col-md-6">
                        <h4 id="menuItemModalName"></h4>
                        <p id="menuItemModalDescription" class="text-muted"></p>
                        <p id="menuItemModalPrice" class="h5 text-primary"></p>
                        <p id="menuItemModalPrepTime" class="small text-muted"></p>
                        
                        <form id="addToCartForm">
                            <input type="hidden" id="menuItemId" name="menu_item_id">
                            
                            <div class="mb-3">
                                <label for="quantity" class="form-label">Quantity:</label>
                                <div class="input-group" style="width: 120px;">
                                    <button type="button" class="btn btn-outline-secondary" onclick="decreaseQuantity()">-</button>
                                    <input type="number" class="form-control text-center" id="quantity" name="quantity" value="1" min="1">
                                    <button type="button" class="btn btn-outline-secondary" onclick="increaseQuantity()">+</button>
                                </div>
                            </div>
                            
                            <div class="mb-3">
                                <label for="specialInstructions" class="form-label">Special Instructions:</label>
                                <textarea class="form-control" id="specialInstructions" name="special_instructions" rows="3" placeholder="Any special requests?"></textarea>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                <button type="button" class="btn btn-primary" onclick="addToCartFromModal()">
                    <i class="fas fa-shopping-cart me-2"></i>Add to Cart
                </button>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    const menuItems = @json($categories->flatMap->availableMenuItems->keyBy('id'));

    function showMenuItemModal(menuItemId) {
        const menuItem = menuItems[menuItemId];
        if (!menuItem) return;

        // Populate modal with menu item data
        document.getElementById('menuItemModalTitle').textContent = menuItem.name;
        document.getElementById('menuItemModalName').textContent = menuItem.name;
        document.getElementById('menuItemModalDescription').textContent = menuItem.description || '';
        document.getElementById('menuItemModalPrice').textContent = '$' + parseFloat(menuItem.price).toFixed(2);
        document.getElementById('menuItemModalPrepTime').textContent = menuItem.prep_time + ' minutes prep time';
        document.getElementById('menuItemId').value = menuItemId;
        document.getElementById('quantity').value = 1;
        document.getElementById('specialInstructions').value = '';

        // Handle image
        const imageElement = document.getElementById('menuItemModalImage');
        if (menuItem.image) {
            imageElement.src = '/storage/' + menuItem.image;
            imageElement.style.display = 'block';
        } else {
            imageElement.style.display = 'none';
        }

        // Show modal
        new bootstrap.Modal(document.getElementById('menuItemModal')).show();
    }

    function increaseQuantity() {
        const quantityInput = document.getElementById('quantity');
        quantityInput.value = parseInt(quantityInput.value) + 1;
    }

    function decreaseQuantity() {
        const quantityInput = document.getElementById('quantity');
        if (parseInt(quantityInput.value) > 1) {
            quantityInput.value = parseInt(quantityInput.value) - 1;
        }
    }

    function addToCartFromModal() {
        const menuItemId = document.getElementById('menuItemId').value;
        const quantity = parseInt(document.getElementById('quantity').value);
        const specialInstructions = document.getElementById('specialInstructions').value;

        addToCart(menuItemId, quantity, specialInstructions);
        
        // Close modal
        bootstrap.Modal.getInstance(document.getElementById('menuItemModal')).hide();
    }
</script>
@endpush
