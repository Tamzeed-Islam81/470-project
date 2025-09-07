@extends('layouts.app')

@section('title', 'Add New Restaurant - FoodHub')

@section('content')
<div class="container py-4">
    <div class="row">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h1 class="h2">
                    <i class="fas fa-plus me-2"></i>Add New Restaurant
                </h1>
                <a href="{{ route('admin.restaurants.index') }}" class="btn btn-outline-secondary">
                    <i class="fas fa-arrow-left me-2"></i>Back to Restaurants
                </a>
            </div>
        </div>
    </div>

    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Restaurant Information</h5>
                </div>
                <div class="card-body">
                    <form action="{{ route('admin.restaurants.store') }}" method="POST">
                        @csrf
                        
                        <!-- Restaurant Details -->
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="name" class="form-label">Restaurant Name *</label>
                                <input type="text" class="form-control @error('name') is-invalid @enderror" 
                                       id="name" name="name" value="{{ old('name') }}" required>
                                @error('name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            <div class="col-md-6 mb-3">
                                <label for="email" class="form-label">Restaurant Email *</label>
                                <input type="email" class="form-control @error('email') is-invalid @enderror" 
                                       id="email" name="email" value="{{ old('email') }}" required>
                                @error('email')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="description" class="form-label">Description</label>
                            <textarea class="form-control @error('description') is-invalid @enderror" 
                                      id="description" name="description" rows="3">{{ old('description') }}</textarea>
                            @error('description')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="address" class="form-label">Address *</label>
                                <textarea class="form-control @error('address') is-invalid @enderror" 
                                          id="address" name="address" rows="2" required>{{ old('address') }}</textarea>
                                @error('address')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            <div class="col-md-6 mb-3">
                                <label for="phone" class="form-label">Phone Number *</label>
                                <input type="tel" class="form-control @error('phone') is-invalid @enderror" 
                                       id="phone" name="phone" value="{{ old('phone') }}" required>
                                @error('phone')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <!-- Delivery Settings -->
                        <hr>
                        <h6 class="mb-3">Delivery Settings</h6>
                        
                        <div class="row">
                            <div class="col-md-4 mb-3">
                                <label for="delivery_fee" class="form-label">Delivery Fee *</label>
                                <div class="input-group">
                                    <span class="input-group-text">$</span>
                                    <input type="number" class="form-control @error('delivery_fee') is-invalid @enderror" 
                                           id="delivery_fee" name="delivery_fee" step="0.01" min="0" 
                                           value="{{ old('delivery_fee', 2.99) }}" required>
                                </div>
                                @error('delivery_fee')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            <div class="col-md-4 mb-3">
                                <label for="min_order_amount" class="form-label">Minimum Order Amount *</label>
                                <div class="input-group">
                                    <span class="input-group-text">$</span>
                                    <input type="number" class="form-control @error('min_order_amount') is-invalid @enderror" 
                                           id="min_order_amount" name="min_order_amount" step="0.01" min="0" 
                                           value="{{ old('min_order_amount', 0) }}" required>
                                </div>
                                @error('min_order_amount')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            <div class="col-md-4 mb-3">
                                <label for="estimated_delivery_time" class="form-label">Estimated Delivery Time *</label>
                                <div class="input-group">
                                    <input type="number" class="form-control @error('estimated_delivery_time') is-invalid @enderror" 
                                           id="estimated_delivery_time" name="estimated_delivery_time" min="1" 
                                           value="{{ old('estimated_delivery_time', 30) }}" required>
                                    <span class="input-group-text">minutes</span>
                                </div>
                                @error('estimated_delivery_time')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <!-- Manager Information -->
                        <hr>
                        <h6 class="mb-3">Restaurant Manager</h6>
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="manager_name" class="form-label">Manager Name *</label>
                                <input type="text" class="form-control @error('manager_name') is-invalid @enderror" 
                                       id="manager_name" name="manager_name" value="{{ old('manager_name') }}" required>
                                @error('manager_name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            <div class="col-md-6 mb-3">
                                <label for="manager_email" class="form-label">Manager Email *</label>
                                <input type="email" class="form-control @error('manager_email') is-invalid @enderror" 
                                       id="manager_email" name="manager_email" value="{{ old('manager_email') }}" required>
                                @error('manager_email')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="manager_password" class="form-label">Manager Password *</label>
                            <input type="password" class="form-control @error('manager_password') is-invalid @enderror" 
                                   id="manager_password" name="manager_password" required>
                            <div class="form-text">Minimum 8 characters</div>
                            @error('manager_password')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                            <a href="{{ route('admin.restaurants.index') }}" class="btn btn-outline-secondary me-md-2">
                                Cancel
                            </a>
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save me-2"></i>Create Restaurant
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
