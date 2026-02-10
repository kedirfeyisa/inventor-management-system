@extends('layouts.frontend')

@section('title', 'Home - Online Store')

@section('content')
<!-- Hero Section -->
<div class="hero-section">
    <div class="container text-center">
        <h1 class="display-4 mb-4">Welcome to Our Store</h1>
        <p class="lead mb-4">Discover amazing products at great prices</p>
        <a href="{{ route('shop') }}" class="btn btn-light btn-lg">
            <i class="bi bi-cart"></i> Shop Now
        </a>
    </div>
</div>

<!-- Categories Section -->
<div class="container my-5">
    <h2 class="text-center mb-4">Shop by Category</h2>
    <div class="text-center">
        @foreach($categories as $category)
            <a href="{{ route('category.show', $category->id) }}" class="category-badge">
                <i class="bi bi-tag"></i> {{ $category->name }} ({{ $category->products_count }})
            </a>
        @endforeach
    </div>
</div>

<!-- Featured Products -->
<div class="container my-5">
    <h2 class="text-center mb-4">Featured Products</h2>
    <div class="row">
        @forelse($featuredProducts as $product)
        <div class="col-md-3 mb-4">
            <div class="card product-card h-100">
                <div class="product-image">
                    <i class="bi bi-box-seam"></i>
                </div>
                <div class="card-body">
                    <span class="badge bg-info mb-2">{{ $product->category->name }}</span>
                    <h5 class="card-title">{{ $product->name }}</h5>
                    <p class="card-text text-muted small">{{ Str::limit($product->description, 60) }}</p>
                    <div class="d-flex justify-content-between align-items-center">
                        <span class="price-tag">Br {{ number_format($product->price, 2) }}</span>
                        <span class="badge bg-success">In Stock: {{ $product->quantity }}</span>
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
        <div class="col-12 text-center">
            <p class="text-muted">No products available at the moment.</p>
        </div>
        @endforelse
    </div>
    
    @if($featuredProducts->count() > 0)
    <div class="text-center mt-4">
        <a href="{{ route('shop') }}" class="btn btn-outline-primary btn-lg">
            View All Products <i class="bi bi-arrow-right"></i>
        </a>
    </div>
    @endif
</div>

<!-- Features Section -->
<div class="bg-light py-5">
    <div class="container">
        <div class="row text-center">
            <div class="col-md-4 mb-3">
                <i class="bi bi-truck" style="font-size: 48px; color: #667eea;"></i>
                <h4 class="mt-3">Fast Delivery</h4>
                <p class="text-muted">Quick and reliable shipping</p>
            </div>
            <div class="col-md-4 mb-3">
                <i class="bi bi-shield-check" style="font-size: 48px; color: #667eea;"></i>
                <h4 class="mt-3">Secure Shopping</h4>
                <p class="text-muted">Safe and secure transactions</p>
            </div>
            <div class="col-md-4 mb-3">
                <i class="bi bi-headset" style="font-size: 48px; color: #667eea;"></i>
                <h4 class="mt-3">24/7 Support</h4>
                <p class="text-muted">Always here to help you</p>
            </div>
        </div>
    </div>
</div>
@endsection
