@extends('shared._Layout')

@section('title')
    All Products
@endsection

@section('body')
    <div class="page-header">
        <h1>Products</h1>
    </div>

    <div class="container-fluid px-0">
                @foreach($products as $product)
                    <div class="col-sm-6 col-lg-4 col-xl-3">
                        <div class="card product-card">
                            <img
                                src="{{ asset($product->P_image) }}"
                                class="product-image"
                                alt="{{ $product->P_name }}"
                                loading="lazy">

                            <div class="card-body d-flex flex-column">
                                <h2 class="product-name">{{ $product->P_name }}</h2>
                                <p class="product-description">{{ $product->P_description }}</p>
                                <p class="product-price">₹{{ number_format((float) $product->P_price, 2) }}</p>

                                {{-- Replace this link with your cart route when cart functionality is available. --}}
                                <button class="btn btn-dark btn-cart mt-auto" type="button" disabled>
                                    Add to Cart
                                </button>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
    </div>
@endsection