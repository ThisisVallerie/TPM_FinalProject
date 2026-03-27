@extends('layouts.master')

@section('title', 'Product Details')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-6">

            <div class="card shadow-sm border-0">
                <div class="card-body">
                    <img 
                        src="{{ asset('storage/' . $product->image) }}" 
                        class="card-img-top"
                        style="height:250px; object-fit:cover;"
                    >
                    <h3 class="fw-bold mb-2">{{ $product->name }}</h3>
                    
                    <p class="text-muted mb-1">
                        Category: {{ $product->category->name ?? 'None' }}
                    </p>

                    <h5 class="text-success fw-bold">
                        ${{ number_format($product->price, 2) }}
                    </h5>

                    <p class="text-muted">
                        Stock: {{ $product->quantity }}
                    </p>

                    <hr>

                    <p class="text-muted">
                        {{ $product->description }}
                    </p>

                    <div class="d-flex gap-2 mt-4">
                        <a href="/edit/{{ $product->id }}"
                           class="btn btn-outline-secondary w-100">
                            Edit
                        </a>

                        <a href="/"
                           class="btn btn-outline-primary w-100">
                            Back
                        </a>
                    </div>

                </div>
            </div>

        </div>
    </div>
</div>
@endsection
