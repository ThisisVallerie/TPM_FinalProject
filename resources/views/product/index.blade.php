@extends('layouts.master')

@section('title', 'Products')

@section('content')
<div class="container-fluid">
    <div class="row">
        <!-- Sidebar -->
        <div class="col-lg-3 mb-4">
            <div class="category-sidebar">
                <h6 class="mb-3">Categories</h6>
                <ul class="list-unstyled">
                    <li>
                        <a href="{{ request()->fullUrlWithQuery(['category' => 'all', 'page' => null]) }}" 
                           class="category-link {{ request()->get('category') == 'all' || !request()->get('category') ? 'active' : '' }}">
                            <i class="bi bi-grid"></i> All Products
                        </a>
                    </li>
                    <li>
                        <a href="{{ request()->fullUrlWithQuery(['category' => 'Electronics', 'page' => null]) }}" 
                           class="category-link {{ request()->get('category') == 'Electronics' ? 'active' : '' }}">
                            <i class="bi bi-cpu"></i> Electronics
                        </a>
                    </li>
                    <li>
                        <a href="{{ request()->fullUrlWithQuery(['category' => 'Clothing', 'page' => null]) }}" 
                           class="category-link {{ request()->get('category') == 'Clothing' ? 'active' : '' }}">
                            <i class="bi bi-bag"></i> Clothing
                        </a>
                    </li>
                    <li>
                        <a href="{{ request()->fullUrlWithQuery(['category' => 'Books', 'page' => null]) }}" 
                           class="category-link {{ request()->get('category') == 'Books' ? 'active' : '' }}">
                            <i class="bi bi-book"></i> Books
                        </a>
                    </li>
                    <li>
                        <a href="{{ request()->fullUrlWithQuery(['category' => 'Home & Garden', 'page' => null]) }}" 
                           class="category-link {{ request()->get('category') == 'Home & Garden' ? 'active' : '' }}">
                            <i class="bi bi-house"></i> Home & Garden
                        </a>
                    </li>
                    <li>
                        <a href="{{ request()->fullUrlWithQuery(['category' => 'Sports', 'page' => null]) }}" 
                           class="category-link {{ request()->get('category') == 'Sports' ? 'active' : '' }}">
                            <i class="bi bi-trophy"></i> Sports
                        </a>
                    </li>
                </ul>

                @if(request()->get('search') || request()->get('category') || request()->get('sort'))
                    <div class="mt-4">
                        <a href="/" class="btn btn-outline-modern btn-modern w-100">
                            <i class="bi bi-x-circle"></i> Clear Filters
                        </a>
                    </div>
                @endif
            </div>
        </div>

        <!-- Main Content -->
        <div class="col-lg-9">
            <!-- Search and Filter Section -->
            <div class="row mb-4 align-items-center">
                <div class="col-md-6">
                    <h2 class="section-title text-start mb-2">Products</h2>
                    @if(request()->get('search'))
                        <p class="text-muted mb-0">
                            Search results for: <strong>"{{ request()->get('search') }}"</strong>
                        </p>
                    @endif
                </div>
                <div class="col-md-6">
                    <form method="GET" action="{{ request()->url() }}" class="d-flex gap-2">
                        <input type="text" name="search" class="form-control search-bar" 
                               placeholder="Search products..." value="{{ request()->get('search') }}">
                        <select name="sort" class="form-control search-bar">
                            <option value="default" {{ request()->get('sort') == 'default' || !request()->get('sort') ? 'selected' : '' }}>
                                Sort by
                            </option>
                            <option value="price_low_high" {{ request()->get('sort') == 'price_low_high' ? 'selected' : '' }}>
                                Price: Low to High
                            </option>
                            <option value="price_high_low" {{ request()->get('sort') == 'price_high_low' ? 'selected' : '' }}>
                                Price: High to Low
                            </option>
                            <option value="name_a_z" {{ request()->get('sort') == 'name_a_z' ? 'selected' : '' }}>
                                Name: A-Z
                            </option>
                            <option value="name_z_a" {{ request()->get('sort') == 'name_z_a' ? 'selected' : '' }}>
                                Name: Z-A
                            </option>
                        </select>
                        @foreach(request()->except(['search', 'sort', 'page']) as $key => $value)
                            <input type="hidden" name="{{ $key }}" value="{{ $value }}">
                        @endforeach
                        <button type="submit" class="btn btn-primary-modern btn-modern">
                            <i class="bi bi-search"></i>
                        </button>
                    </form>
                </div>
            </div>

            @auth
                @if(Auth::user()->role === 'ADMIN')
                    <div class="alert alert-info mb-4">
                        <i class="bi bi-info-circle"></i> You are logged in as an admin. You can manage products and view all details.
                        <div class="mt-2">
                            <a href="/create" class="btn btn-primary-modern btn-modern">
                                <i class="bi bi-plus-circle"></i> Add Product
                            </a>
                        </div>
                    </div>
                @endif
            @endauth

            <!-- Active Filters -->
            @if(request()->get('search') || request()->get('category') || request()->get('sort'))
                <div class="alert alert-light mb-4">
                    <div class="d-flex align-items-center flex-wrap gap-2">
                        <small class="text-muted">Active filters:</small>
                        @if(request()->get('search'))
                            <span class="badge bg-primary">
                                Search: {{ request()->get('search') }}
                                <a href="{{ request()->fullUrlWithQuery(['search' => null, 'page' => null]) }}" class="text-white text-decoration-none ms-1">
                                    <i class="bi bi-x"></i>
                                </a>
                            </span>
                        @endif
                        @if(request()->get('category'))
                            <span class="badge bg-success">
                                Category: {{ request()->get('category') }}
                                <a href="{{ request()->fullUrlWithQuery(['category' => null, 'page' => null]) }}" class="text-white text-decoration-none ms-1">
                                    <i class="bi bi-x"></i>
                                </a>
                            </span>
                        @endif
                        @if(request()->get('sort') && request()->get('sort') != 'default')
                            <span class="badge bg-info">
                                Sort: {{ request()->get('sort') == 'price_low_high' ? 'Price Low to High' : 
                                       (request()->get('sort') == 'price_high_low' ? 'Price High to Low' : 
                                       (request()->get('sort') == 'name_a_z' ? 'Name A-Z' : 'Name Z-A')) }}
                                <a href="{{ request()->fullUrlWithQuery(['sort' => null, 'page' => null]) }}" class="text-white text-decoration-none ms-1">
                                    <i class="bi bi-x"></i>
                                </a>
                            </span>
                        @endif
                    </div>
                </div>
            @endif

            <!-- Products Grid -->
            <div class="row g-4">
                @forelse ($products as $product)
                    <div class="col-md-6 col-lg-4">
                        <div class="card product-card h-100">
                            <div class="position-relative">
                                <img src="{{ asset('storage/' . $product->image) }}" 
                                     class="card-img-top" 
                                     alt="{{ $product->name }}">
                                @if($product->quantity <= 0)
                                    <div class="position-absolute top-0 start-0 m-2">
                                        <span class="badge bg-danger">Out of Stock</span>
                                    </div>
                                @endif
                            </div>
                            
                            <div class="card-body d-flex flex-column">
                                <div class="mb-2">
                                    <small class="text-muted">{{ $product->category->name ?? 'Uncategorized' }}</small>
                                </div>
                                
                                <h5 class="product-title">{{ $product->name }}</h5>
                                
                                <p class="text-muted small flex-grow-1">
                                    {{ Str::limit($product->description, 100) }}
                                </p>
                                
                                <div class="d-flex justify-content-between align-items-center mb-3">
                                    <h6 class="product-price mb-0">${{ number_format($product->price, 2) }}</h6>
                                    <small class="text-muted">Stock: {{ $product->quantity }}</small>
                                </div>
                                
                                <div class="d-flex gap-2">
                                    <a href="/show/{{ $product->id }}" 
                                       class="btn btn-outline-modern btn-modern flex-fill">
                                        <i class="bi bi-eye"></i> View
                                    </a>
                                    
                                    @auth
                                        @if(Auth::user()->role !== 'ADMIN')
                                            @if($product->quantity > 0)
                                                <form action="/cart/add" method="POST" class="flex-fill">
                                                    @csrf
                                                    <input type="hidden" name="product_id" value="{{ $product->id }}">
                                                    <button type="submit" class="btn btn-primary-modern btn-modern flex-fill">
                                                        <i class="bi bi-cart-plus"></i> Add
                                                    </button>
                                                </form>
                                            @else
                                                <button class="btn btn-secondary btn-modern flex-fill" disabled>
                                                    <i class="bi bi-cart-x"></i> Unavailable
                                                </button>
                                            @endif
                                        @endif
                                    @endauth
                                </div>

                                @if($product->quantity <= 0)
                                    <div class="alert alert-warning mt-2 mb-0 py-2">
                                        <small class="mb-0">
                                            <i class="bi bi-exclamation-triangle"></i> 
                                            Barang sudah habis, silakan tunggu hingga barang di-restock ulang
                                        </small>
                                    </div>
                                @endif

                                @auth
                                    @if(Auth::user()->role === 'ADMIN')
                                        <div class="d-flex gap-2 mt-3">
                                            <a href="/edit/{{ $product->id }}" 
                                               class="btn btn-outline-secondary btn-modern flex-fill">
                                                <i class="bi bi-pencil"></i> Edit
                                            </a>
                                            <form action="/delete/{{ $product->id }}" 
                                                  method="POST" 
                                                  class="flex-fill"
                                                  onsubmit="return confirm('Delete this product?')">
                                                @csrf
                                                @method('DELETE')
                
                                                <button class="btn btn-outline-danger btn-modern w-100">
                                                    <i class="bi bi-trash"></i> Delete
                                                </button>
                                            </form>
                                        </div>
                                    @endif
                                @endauth
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-12">
                        <div class="text-center py-5">
                            <i class="bi bi-box display-1 text-muted"></i>
                            <h4 class="mt-3 text-muted">No products found</h4>
                            <p class="text-muted">
                                @if(request()->get('search') || request()->get('category'))
                                    Try adjusting your filters or 
                                    <a href="/" class="text-decoration-none">browse all products</a>
                                @else
                                    Check back later for new products!
                                @endif
                            </p>
                            @auth
                                @if(Auth::user()->role === 'ADMIN')
                                    <a href="/create" class="btn btn-primary-modern btn-modern">
                                        <i class="bi bi-plus-circle"></i> Add First Product
                                    </a>
                                @endif
                            @endauth
                        </div>
                    </div>
                @endforelse
            </div>

            <!-- Recommendations Section -->
            @if($products->count() > 0 && !request()->get('search') && !request()->get('category'))
                <section class="mt-5">
                    <h3 class="section-title">Explore our recommendations</h3>
                    <div class="row g-4">
                        @foreach($products->take(4) as $product)
                            <div class="col-md-6 col-lg-3">
                                <div class="card product-card h-100">
                                    <img src="{{ asset('storage/' . $product->image) }}" 
                                         class="card-img-top" 
                                         alt="{{ $product->name }}">
                                    <div class="card-body">
                                        <h6 class="product-title">{{ $product->name }}</h6>
                                        <h6 class="product-price">${{ number_format($product->price, 2) }}</h6>
                                        <a href="/show/{{ $product->id }}" 
                                           class="btn btn-outline-modern btn-modern w-100">
                                            View Details
                                        </a>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </section>
            @endif

            <!-- Pagination -->
            @if($products->hasPages())
                <div class="d-flex justify-content-center mt-4">
                    {{ $products->links() }}
                </div>
            @endif
        </div>
    </div>
</div>

<style>
.category-link.active {
    background: var(--accent-color) !important;
    color: white !important;
}
</style>
@endsection