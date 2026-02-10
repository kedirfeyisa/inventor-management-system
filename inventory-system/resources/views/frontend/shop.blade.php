@extends('layouts.frontend')

@section('title', 'Shop - Online Store')

@section('content')
<div class="container my-5">
    <h1 class="mb-4"><i class="bi bi-grid"></i> All Products</h1>
    
    <!-- Categories Filter -->
    <div class="mb-4">
        <strong>Filter by Category:</strong>
        <a href="{{ route('shop') }}" class="category-badge">All Products</a>
        @foreach($categories as $category)
            <a href="{{ route('category.show', $category->id) }}" class="category-badge">
                {{ $category->name }}
            </a>
        @endforeach
    </div>

    <!-- Products Grid -->
    <div class="row">
        @forelse($products as $product)
        <div class="col-md-3 mb-4">
            <div class="card product-card h-100">
                <div class="product-image">
                    <i class="bi bi-box-seam"></i>
                </div>
                <div class="card-body">
                    <span class="badge bg-info mb-2">{{ $product->category->name }}</span>
                    <h5 class="card-title">{{ $product->name }}</h5>
                    <p class="text-muted small">SKU: {{ $product->sku }}</p>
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
            <h3 class="mt-3 text-muted">No Products Found</h3>
            <p class="text-muted">Check back later for new products!</p>
        </div>
        @endforelse
    </div>

    <!-- Pagination -->
    <div class="mt-4">
        {{ $products->links() }}
    </div>
</div>
@endsection
