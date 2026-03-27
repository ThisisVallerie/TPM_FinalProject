@extends('layouts.master')

@section('title', 'Shopping Cart')

@section('content')
<div class="container">
    <!-- Cart Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="section-title text-start mb-2">Shopping Cart</h2>
            <p class="text-muted mb-0">Invoice #: INV-{{ date('Ymd') }}-{{ str_pad(Auth::id(), 4, '0', STR_PAD_LEFT) }}-{{ substr(microtime(true), -3) }}</p>
        </div>
        <a href="/" class="btn btn-outline-modern btn-modern">
            <i class="bi bi-arrow-left"></i> Continue Shopping
        </a>
    </div>

    @forelse ($cartItems as $item)
        <div class="card mb-3 border-0 shadow-sm">
            <div class="card-body p-4">
                <div class="row align-items-center">
                    <div class="col-md-2">
                        <img src="{{ asset('storage/' . $item->product->image) }}" 
                             class="img-fluid rounded" 
                             alt="{{ $item->product->name }}"
                             style="max-height: 100px; object-fit: cover;">
                    </div>
                    <div class="col-md-4">
                        <h5 class="product-title mb-1">{{ $item->product->name }}</h5>
                        <small class="text-muted">Category: {{ $item->product->category->name ?? 'None' }}</small>
                    </div>
                    <div class="col-md-2">
                        <h6 class="product-price mb-1">${{ number_format($item->product->price, 2) }}</h6>
                        <small class="text-muted">Stock: {{ $item->product->quantity }}</small>
                        @if($item->product->quantity < $item->quantity)
                            <div class="text-danger small mt-1">
                                <i class="bi bi-exclamation-triangle"></i> 
                                @if($item->product->quantity <= 0)
                                    Barang sudah habis
                                @else
                                    Stok tidak mencukupi!
                                @endif
                            </div>
                        @endif
                    </div>
                    <div class="col-md-2">
                        <form action="{{ route('cart.update', $item->id) }}" method="POST" class="d-flex align-items-center">
                            @csrf
                            @method('PUT')
                            <input type="number" name="quantity" value="{{ $item->quantity }}" 
                                   min="1" max="{{ $item->product->quantity }}" 
                                   class="form-control form-control-modern me-2" style="width: 80px;"
                                   @if($item->product->quantity < $item->quantity) 
                                       title="Stok tidak mencukupi! Maks: {{ $item->product->quantity }}"
                                   @endif>
                            <button type="submit" class="btn btn-outline-modern btn-modern" 
                                    @if($item->product->quantity < $item->quantity) disabled
                                    @endif>Update</button>
                        </form>
                    </div>
                    <div class="col-md-1">
                        <h6 class="fw-bold mb-0">${{ number_format($item->product->price * $item->quantity, 2) }}</h6>
                    </div>
                    <div class="col-md-1">
                        <form action="{{ route('cart.remove', $item->id) }}" method="POST" 
                              onsubmit="return confirm('Remove this item from cart?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-outline-danger btn-modern">
                                <i class="bi bi-trash"></i>
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    @empty
        <div class="text-center py-5">
            <div class="auth-section mx-auto" style="max-width: 500px;">
                <i class="bi bi-cart-x display-1 text-muted"></i>
                <h4 class="mt-3 text-muted">Your cart is empty</h4>
                <p class="text-muted">Start shopping to add items to your cart!</p>
                <a href="/" class="btn btn-primary-modern btn-modern">
                    <i class="bi bi-shop"></i> Start Shopping
                </a>
            </div>
        </div>
    @endforelse

    @if($cartItems->count() > 0)
        <!-- Stock Validation Warning -->
        @foreach($cartItems as $item)
            @if($item->product->quantity < $item->quantity)
                <div class="alert alert-warning alert-dismissible fade show" role="alert">
                    <i class="bi bi-exclamation-triangle"></i>
                    @if($item->product->quantity <= 0)
                        Barang "{{ $item->product->name }}" sudah habis, silakan tunggu hingga barang di-restock ulang
                    @else
                        Stok barang "{{ $item->product->name }}" tidak mencukupi! Stok tersedia: {{ $item->product->quantity }}, Anda memesan: {{ $item->quantity }}
                    @endif
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
                @break
            @endif
        @endforeach

        <!-- Shipping Information -->
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white border-0">
                <h5 class="mb-0">Shipping Information</h5>
            </div>
            <div class="card-body">
                <form action="{{ route('cart.checkout') }}" method="POST">
                    @csrf
                    <div class="row">
                        <div class="col-md-8">
                            <div class="mb-3">
                                <label for="address" class="form-label fw-semibold">Delivery Address</label>
                                <textarea name="address" id="address" class="form-control form-control-modern" rows="3" 
                                          placeholder="Enter your complete delivery address" required></textarea>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="mb-3">
                                <label for="kode_pos" class="form-label fw-semibold">Postal Code (Kode Pos)</label>
                                <input type="text" name="kode_pos" id="kode_pos" class="form-control form-control-modern" 
                                       placeholder="12345" maxlength="10" required>
                            </div>
                        </div>
                    </div>
                    
                    <div class="row align-items-center">
                        <div class="col-md-8">
                            <div class="d-flex align-items-center">
                                <h5 class="mb-0 me-3">Total Amount:</h5>
                                <h4 class="product-price mb-0">${{ number_format($total, 2) }}</h4>
                            </div>
                        </div>
                        <div class="col-md-4">
                            @foreach($cartItems as $item)
                                @if($item->product->quantity < $item->quantity)
                                    <button type="button" class="btn btn-secondary btn-modern w-100" disabled>
                                        <i class="bi bi-exclamation-triangle"></i> Stock Issue
                                    </button>
                                    @break
                                @endif
                                @if($loop->last)
                                    <button type="submit" class="btn btn-primary-modern btn-modern w-100">
                                        <i class="bi bi-credit-card"></i> Checkout
                                    </button>
                                @endif
                            @endforeach
                        </div>
                    </div>
                </form>
            </div>
        </div>
    @endif
</div>
@endsection
