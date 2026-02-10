@extends('layouts.frontend')

@section('title', $product->name . ' - Online Store')

@section('content')
<div class="container my-5">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
            <li class="breadcrumb-item"><a href="{{ route('shop') }}">Shop</a></li>
            <li class="breadcrumb-item"><a href="{{ route('category.show', $product->category_id) }}">{{ $product->category->name }}</a></li>
            <li class="breadcrumb-item active">{{ $product->name }}</li>
        </ol>
    </nav>

    <div class="row">
        <!-- Product Image -->
        <div class="col-md-6 mb-4">
            <div class="card">
                <div class="product-image" style="height: 400px;">
                    <i class="bi bi-box-seam"></i>
                </div>
            </div>
        </div>

        <!-- Product Details -->
        <div class="col-md-6">
            <span class="badge bg-info mb-2">{{ $product->category->name }}</span>
            <h1 class="mb-3">{{ $product->name }}</h1>
            <p class="text-muted">SKU: {{ $product->sku }}</p>
            
            <div class="mb-4">
                <span class="price-tag" style="font-size: 36px;">Br {{ number_format($product->price, 2) }}</span>
            </div>

            <div class="mb-4">
                @if($product->quantity > 0)
                    <span class="badge bg-success p-2">
                        <i class="bi bi-check-circle"></i> In Stock ({{ $product->quantity }} available)
                    </span>
                @else
                    <span class="badge bg-danger p-2">
                        <i class="bi bi-x-circle"></i> Out of Stock
                    </span>
                @endif
            </div>

            <div class="mb-4">
                <h5>Description</h5>
                <p>{{ $product->description ?: 'No description available.' }}</p>
            </div>

            @if($product->quantity > 0)
            <div class="d-grid gap-2">
                <button class="btn btn-primary btn-lg" onclick="alert('Shopping cart feature coming soon!')">
                    <i class="bi bi-cart-plus"></i> Add to Cart
                </button>
                <button class="btn btn-outline-primary btn-lg" onclick="alert('Buy now feature coming soon!')">
                    <i class="bi bi-lightning"></i> Buy Now
                </button>
            </div>
            @else
            <div class="alert alert-warning">
                <i class="bi bi-exclamation-triangle"></i> This product is currently out of stock.
            </div>
            @endif
        </div>
    </div>

    <!-- Related Products -->
    @if($relatedProducts->count() > 0)
    <div class="mt-5">
        <h3 class="mb-4">Related Products</h3>
        <div class="row">
            @foreach($relatedProducts as $related)
            <div class="col-md-3 mb-4">
                <div class="card product-card h-100">
                    <div class="product-image" style="height: 200px; font-size: 60px;">
                        <i class="bi bi-box-seam"></i>
                    </div>
                    <div class="card-body">
                        <h6 class="card-title">{{ $related->name }}</h6>
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="price-tag" style="font-size: 18px;">Br {{ number_format($related->price, 2) }}</span>
                        </div>
                    </div>
                    <div class="card-footer bg-white border-0">
                        <a href="{{ route('product.show', $related->id) }}" class="btn btn-sm btn-primary w-100">
                            View Details
                        </a>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
    @endif
</div>
@endsection
