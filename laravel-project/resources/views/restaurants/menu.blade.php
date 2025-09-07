@extends('layouts.app')

@section('title', $restaurant->name . ' Menu - FoodHub')

@section('content')
<div class="container py-4">
    <!-- Restaurant Header -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h1 class="h2 mb-2">{{ $restaurant->name }} Menu</h1>
                            <p class="text-muted mb-0">{{ $restaurant->description }}</p>
                        </div>
                        <div class="text-end">
                            <div class="restaurant-info">
                                <p class="mb-1"><strong>Delivery Fee:</strong> ${{ number_format($restaurant->delivery_fee, 2) }}</p>
                                <p class="mb-1"><strong>Min Order:</strong> ${{ number_format($restaurant->min_order_amount, 2) }}</p>
                                <p class="mb-0"><strong>Delivery Time:</strong> {{ $restaurant->estimated_delivery_time }} min</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Categories and Menu Items -->
    @forelse($categories as $category)
        <div class="row mb-5">
            <div class="col-12">
                <h2 class="h3 mb-4 text-secondary">
                    <i class="fas fa-utensils me-2"></i>{{ $category->name }}
                </h2>
                @if($category->description)
                    <p class="text-muted mb-4">{{ $category->description }}</p>
                @endif
            </div>
            
            @forelse($category->availableMenuItems as $menuItem)
                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="card menu-item-card h-100">
                        @if($menuItem->image)
                            <img src="{{ asset('storage/' . $menuItem->image) }}" class="card-img-top menu-item-image" alt="{{ $menuItem->name }}">
                        @else
                            <div class="menu-item-image bg-light d-flex align-items-center justify-content-center">
                                <i class="fas fa-image fa-3x text-muted"></i>
                            </div>
                        @endif
                        
                        <div class="card-body d-flex flex-column">
                            <h5 class="card-title">{{ $menuItem->name }}</h5>
                            <p class="card-text text-muted flex-grow-1">
                                {{ Str::limit($menuItem->description, 100) }}
                            </p>
                            
                            @if($menuItem->ingredients)
                                <p class="small text-muted mb-2">
                                    <strong>Ingredients:</strong> {{ Str::limit($menuItem->ingredients, 80) }}
                                </p>
                            @endif
                            
                            @if($menuItem->allergens)
                                <p class="small text-warning mb-2">
                                    <strong>Allergens:</strong> {{ $menuItem->allergens }}
                                </p>
                            @endif
                            
                            <div class="d-flex justify-content-between align-items-center mt-auto">
                                <div>
                                    <span class="h5 text-primary">${{ number_format($menuItem->price, 2) }}</span>
                                    <small class="text-muted d-block">{{ $menuItem->prep_time }} min</small>
                                </div>
                                <button class="btn btn-primary btn-sm" onclick="showMenuItemModal({{ $menuItem->id }})">
                                    <i class="fas fa-plus"></i> Add to Cart
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12">
                    <div class="alert alert-info">
                        <i class="fas fa-info-circle me-2"></i>
                        No items available in this category at the moment.
                    </div>
                </div>
            @endforelse
        </div>
    @empty
        <div class="row">
            <div class="col-12 text-center">
                <div class="alert alert-warning">
                    <i class="fas fa-exclamation-triangle me-2"></i>
                    No menu items available at the moment. Please check back later.
                </div>
            </div>
        </div>
    @endforelse
</div>

<!-- Menu Item Modal -->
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
                        
                        <div id="menuItemModalIngredients" class="mb-3" style="display: none;">
                            <h6>Ingredients:</h6>
                            <p class="small"></p>
                        </div>
                        
                        <div id="menuItemModalAllergens" class="mb-3" style="display: none;">
                            <h6>Allergens:</h6>
                            <p class="small text-warning"></p>
                        </div>
                        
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

        // Handle ingredients
        const ingredientsDiv = document.getElementById('menuItemModalIngredients');
        if (menuItem.ingredients) {
            ingredientsDiv.querySelector('p').textContent = menuItem.ingredients;
            ingredientsDiv.style.display = 'block';
        } else {
            ingredientsDiv.style.display = 'none';
        }

        // Handle allergens
        const allergensDiv = document.getElementById('menuItemModalAllergens');
        if (menuItem.allergens) {
            allergensDiv.querySelector('p').textContent = menuItem.allergens;
            allergensDiv.style.display = 'block';
        } else {
            allergensDiv.style.display = 'none';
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
