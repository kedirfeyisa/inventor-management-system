@extends('layouts.frontend')

@section('title', $category->name . ' - Online Store')

@section('content')
<div class="container my-5">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
            <li class="breadcrumb-item"><a href="{{ route('shop') }}">Shop</a></li>
            <li class="breadcrumb-item active">{{ $category->name }}</li>
        </ol>
    </nav>

    <h1 class="mb-4">
        <i class="bi bi-tag"></i> {{ $category->name }}
    </h1>
    
    @if($category->description)
    <p class="lead text-muted mb-4">{{ $category->description }}</p>
    @endif

    <div class="row">
        @forelse($products as $product)
        <div class="col-md-3 mb-4">
            <div class="card product-card h-100">
                <div class="product-image">
                    <i class="bi bi-box-seam"></i>
                </div>
                <div class="card-body">
                    <h5 class="card-title">{{ $product->name }}</h5>
                    <p class="text-muted small">{{ Str::limit($product->description, 50) }}</p>
                    <div class="d-flex justify-content-between align-items-center">
                        <span class="price-tag">Br {{ number_format($product->price, 2) }}</span>
                        <span class="badge bg-success">{{ $product->quantity }} left</span>
                    </div>
                </div>
                <div class="card-footer bg-white border-0">
                    <a href="{{ route('product.show', $product->id) }}" class="btn btn-primary w-100">
                        <i class="bi bi-eye"></i> View Details
                    </a>
                </div>
            </div>
        </div>
        @empty
        <div class="col-12 text-center py-5">
            <i class="bi bi-inbox" style="font-size: 64px; color: #ccc;"></i>
            <h3 class="mt-3 text-muted">No Products in This Category</h3>
            <a href="{{ route('shop') }}" class="btn btn-primary mt-3">Browse All Products</a>
        </div>
        @endforelse
    </div>

    <!-- Pagination -->
    <div class="mt-4">
        {{ $products->links() }}
    </div>
</div>
@endsection
