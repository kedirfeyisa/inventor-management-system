@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2><i class="bi bi-speedometer2"></i> Dashboard - {{ ucfirst(auth()->user()->role) }}</h2>
</div>

<!-- Common Statistics -->
<div class="row mb-4">
    <div class="col-md-4 mb-3">
        <div class="card text-white" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
            <div class="card-body">
                <h5 class="card-title"><i class="bi bi-box"></i> Total Products</h5>
                <h2 class="mb-0">{{ $totalProducts }}</h2>
            </div>
        </div>
    </div>
    <div class="col-md-4 mb-3">
        <div class="card text-white" style="background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);">
            <div class="card-body">
                <h5 class="card-title"><i class="bi bi-tags"></i> Categories</h5>
                <h2 class="mb-0">{{ $totalCategories }}</h2>
            </div>
        </div>
    </div>
    <div class="col-md-4 mb-3">
        <div class="card text-white" style="background: linear-gradient(135deg, #fa709a 0%, #fee140 100%);">
            <div class="card-body">
                <h5 class="card-title"><i class="bi bi-exclamation-triangle"></i> Low Stock</h5>
                <h2 class="mb-0">{{ $lowStockProducts }}</h2>
            </div>
        </div>
    </div>
</div>

<!-- Role-Specific Statistics -->
@if(auth()->user()->isAdmin())
<div class="mb-4">
    <h4 class="mb-3"><i class="bi bi-shield-check"></i> Admin Overview</h4>
    <div class="row">
        <div class="col-md-3 mb-3">
            <div class="card text-white bg-primary">
                <div class="card-body">
                    <h6 class="card-title"><i class="bi bi-people"></i> Total Users</h6>
                    <h3 class="mb-0">{{ $roleStats['totalUsers'] }}</h3>
                    <small>Admins: {{ $roleStats['adminCount'] }} | Managers: {{ $roleStats['managerCount'] }} | Storekeepers: {{ $roleStats['storekeeperCount'] }}</small>
                </div>
            </div>
        </div>
        <div class="col-md-3 mb-3">
            <div class="card text-white bg-success">
                <div class="card-body">
                    <h6 class="card-title"><i class="bi bi-truck"></i> Suppliers</h6>
                    <h3 class="mb-0">{{ $roleStats['totalSuppliers'] }}</h3>
                </div>
            </div>
        </div>
        <div class="col-md-6 mb-3">
            <div class="card text-white bg-info">
                <div class="card-body">
                    <h6 class="card-title"><i class="bi bi-currency-dollar"></i> Total Stock Value</h6>
                    <h3 class="mb-0">Br {{ number_format($roleStats['totalStockValue'], 2) }}</h3>
                </div>
            </div>
        </div>
    </div>
</div>
@elseif(auth()->user()->isManager())
<div class="mb-4">
    <h4 class="mb-3"><i class="bi bi-briefcase"></i> Manager Overview</h4>
    <div class="row">
        <div class="col-md-3 mb-3">
            <div class="card text-white bg-success">
                <div class="card-body">
                    <h6 class="card-title"><i class="bi bi-truck"></i> Suppliers</h6>
                    <h3 class="mb-0">{{ $roleStats['totalSuppliers'] }}</h3>
                </div>
            </div>
        </div>
        <div class="col-md-3 mb-3">
            <div class="card text-white bg-info">
                <div class="card-body">
                    <h6 class="card-title"><i class="bi bi-currency-dollar"></i> Stock Value</h6>
                    <h3 class="mb-0">Br {{ number_format($roleStats['totalStockValue'], 2) }}</h3>
                </div>
            </div>
        </div>
        <div class="col-md-3 mb-3">
            <div class="card text-white bg-primary">
                <div class="card-body">
                    <h6 class="card-title"><i class="bi bi-arrow-down-circle"></i> Today's Incoming</h6>
                    <h3 class="mb-0">{{ $roleStats['incomingStock'] }}</h3>
                    <small>units</small>
                </div>
            </div>
        </div>
        <div class="col-md-3 mb-3">
            <div class="card text-white bg-warning">
                <div class="card-body">
                    <h6 class="card-title"><i class="bi bi-arrow-up-circle"></i> Today's Outgoing</h6>
                    <h3 class="mb-0">{{ $roleStats['outgoingStock'] }}</h3>
                    <small>units</small>
                </div>
            </div>
        </div>
    </div>
</div>
@elseif(auth()->user()->isStorekeeper())
<div class="mb-4">
    <h4 class="mb-3"><i class="bi bi-box-seam"></i> Storekeeper Overview</h4>
    <div class="row">
        <div class="col-md-3 mb-3">
            <div class="card text-white bg-primary">
                <div class="card-body">
                    <h6 class="card-title"><i class="bi bi-clock-history"></i> Today's Movements</h6>
                    <h3 class="mb-0">{{ $roleStats['todayMovements'] }}</h3>
                </div>
            </div>
        </div>
        <div class="col-md-3 mb-3">
            <div class="card text-white bg-success">
                <div class="card-body">
                    <h6 class="card-title"><i class="bi bi-arrow-down-circle"></i> Incoming Today</h6>
                    <h3 class="mb-0">{{ $roleStats['incomingStock'] }}</h3>
                    <small>units</small>
                </div>
            </div>
        </div>
        <div class="col-md-3 mb-3">
            <div class="card text-white bg-warning">
                <div class="card-body">
                    <h6 class="card-title"><i class="bi bi-arrow-up-circle"></i> Outgoing Today</h6>
                    <h3 class="mb-0">{{ $roleStats['outgoingStock'] }}</h3>
                    <small>units</small>
                </div>
            </div>
        </div>
        <div class="col-md-3 mb-3">
            <div class="card text-white bg-danger">
                <div class="card-body">
                    <h6 class="card-title"><i class="bi bi-exclamation-octagon"></i> Critical Stock</h6>
                    <h3 class="mb-0">{{ $roleStats['criticalStock'] }}</h3>
                    <small>≤ 5 units</small>
                </div>
            </div>
        </div>
    </div>
</div>
@endif

<!-- Recent Stock Movements -->
<div class="card">
    <div class="card-header bg-white">
        <h5 class="mb-0"><i class="bi bi-clock-history"></i> Recent Stock Movements</h5>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>Product</th>
                        <th>Type</th>
                        <th>Quantity</th>
                        <th>Date</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($recentMovements as $movement)
                    <tr>
                        <td>{{ $movement->product->name }}</td>
                        <td>
                            <span class="badge {{ $movement->type === 'in' ? 'bg-success' : 'bg-danger' }}">
                                {{ strtoupper($movement->type) }}
                            </span>
                        </td>
                        <td>{{ $movement->quantity }}</td>
                        <td>{{ $movement->created_at->format('M d, Y H:i') }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" class="text-center text-muted">No recent movements</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Quick Actions -->
<div class="row mt-4">
    <div class="col-12">
        <h5 class="mb-3"><i class="bi bi-lightning"></i> Quick Actions</h5>
    </div>
    @if(auth()->user()->isAdmin())
    <div class="col-md-3 mb-3">
        <a href="{{ route('admin.users.create') }}" class="btn btn-primary w-100">
            <i class="bi bi-person-plus"></i> Add User
        </a>
    </div>
    @endif
    @if(auth()->user()->isAdmin() || auth()->user()->isManager())
    <div class="col-md-3 mb-3">
        <a href="{{ route('admin.suppliers.create') }}" class="btn btn-success w-100">
            <i class="bi bi-truck"></i> Add Supplier
        </a>
    </div>
    @endif
    <div class="col-md-3 mb-3">
        <a href="{{ route('admin.products.create') }}" class="btn btn-info w-100">
            <i class="bi bi-box"></i> Add Product
        </a>
    </div>
    <div class="col-md-3 mb-3">
        <a href="{{ route('admin.stock-movements.create') }}" class="btn btn-warning w-100">
            <i class="bi bi-arrow-left-right"></i> Record Movement
        </a>
    </div>
</div>
@endsection
