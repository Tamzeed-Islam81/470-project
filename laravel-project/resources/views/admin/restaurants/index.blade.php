@extends('layouts.app')

@section('title', 'Manage Restaurants - FoodHub')

@section('content')
<div class="container py-4">
    <div class="row">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h1 class="h2">
                    <i class="fas fa-store me-2"></i>Manage Restaurants
                </h1>
                <a href="{{ route('admin.restaurants.create') }}" class="btn btn-primary">
                    <i class="fas fa-plus me-2"></i>Add New Restaurant
                </a>
            </div>
        </div>
    </div>

    <!-- Restaurants Table -->
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    @if($restaurants->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>Restaurant</th>
                                        <th>Contact</th>
                                        <th>Delivery Info</th>
                                        <th>Manager</th>
                                        <th>Status</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($restaurants as $restaurant)
                                        <tr>
                                            <td>
                                                <div>
                                                    <strong>{{ $restaurant->name }}</strong><br>
                                                    <small class="text-muted">{{ Str::limit($restaurant->description, 50) }}</small><br>
                                                    <small class="text-muted">{{ $restaurant->address }}</small>
                                                </div>
                                            </td>
                                            <td>
                                                <div>
                                                    <small class="text-muted">{{ $restaurant->phone }}</small><br>
                                                    <small class="text-muted">{{ $restaurant->email }}</small>
                                                </div>
                                            </td>
                                            <td>
                                                <div>
                                                    <small class="text-muted">Fee: ${{ number_format($restaurant->delivery_fee, 2) }}</small><br>
                                                    <small class="text-muted">Min: ${{ number_format($restaurant->min_order_amount, 2) }}</small><br>
                                                    <small class="text-muted">Time: {{ $restaurant->estimated_delivery_time }} min</small>
                                                </div>
                                            </td>
                                            <td>
                                                @if($restaurant->users->where('role', 'manager')->first())
                                                    <div>
                                                        <strong>{{ $restaurant->users->where('role', 'manager')->first()->name }}</strong><br>
                                                        <small class="text-muted">{{ $restaurant->users->where('role', 'manager')->first()->email }}</small>
                                                    </div>
                                                @else
                                                    <span class="text-muted">No manager assigned</span>
                                                @endif
                                            </td>
                                            <td>
                                                <span class="badge bg-{{ $restaurant->is_active ? 'success' : 'danger' }}">
                                                    {{ $restaurant->is_active ? 'Active' : 'Inactive' }}
                                                </span>
                                            </td>
                                            <td>
                                                <div class="btn-group btn-group-sm">
                                                    <a href="{{ route('admin.restaurants.show', $restaurant) }}" 
                                                       class="btn btn-outline-info" title="View Details">
                                                        <i class="fas fa-eye"></i>
                                                    </a>
                                                    <a href="{{ route('admin.restaurants.edit', $restaurant) }}" 
                                                       class="btn btn-outline-primary" title="Edit">
                                                        <i class="fas fa-edit"></i>
                                                    </a>
                                                    <button type="button" class="btn btn-outline-{{ $restaurant->is_active ? 'warning' : 'success' }}" 
                                                            onclick="toggleStatus({{ $restaurant->id }})" 
                                                            title="{{ $restaurant->is_active ? 'Deactivate' : 'Activate' }}">
                                                        <i class="fas fa-{{ $restaurant->is_active ? 'pause' : 'play' }}"></i>
                                                    </button>
                                                    <button type="button" class="btn btn-outline-danger" 
                                                            onclick="deleteRestaurant({{ $restaurant->id }})" title="Delete">
                                                        <i class="fas fa-trash"></i>
                                                    </button>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                        <!-- Pagination -->
                        <div class="d-flex justify-content-center mt-4">
                            {{ $restaurants->links() }}
                        </div>
                    @else
                        <div class="text-center text-muted py-5">
                            <i class="fas fa-store fa-4x mb-3"></i>
                            <h4>No restaurants found</h4>
                            <p>Get started by adding your first restaurant.</p>
                            <a href="{{ route('admin.restaurants.create') }}" class="btn btn-primary">
                                <i class="fas fa-plus me-2"></i>Add Restaurant
                            </a>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Delete Confirmation Modal -->
<div class="modal fade" id="deleteModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Confirm Delete</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p>Are you sure you want to delete this restaurant? This action cannot be undone.</p>
                <p class="text-danger"><strong>Warning:</strong> This will also delete all associated managers and menu items.</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <form id="deleteForm" method="POST" style="display: inline;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger">Delete Restaurant</button>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Toggle Status Form -->
<form id="toggleStatusForm" method="POST" style="display: none;">
    @csrf
    @method('POST')
</form>
@endsection

@push('scripts')
<script>
    function deleteRestaurant(restaurantId) {
        const form = document.getElementById('deleteForm');
        form.action = `/admin/restaurants/${restaurantId}`;
        new bootstrap.Modal(document.getElementById('deleteModal')).show();
    }

    function toggleStatus(restaurantId) {
        const form = document.getElementById('toggleStatusForm');
        form.action = `/admin/restaurants/${restaurantId}/toggle-status`;
        form.submit();
    }
</script>
@endpush
