@extends('shared._Layout')

@section('title')
    Manage Category
@endsection

@section('body')
    <div class="container-fluid">
        <div class="row g-4">
            <!-- PRODUCT 1 -->
            <div class="col-sm-6 col-lg-4 col-xl-3">
                <div class="card product-card">
                    <img
                        src="https://images.unsplash.com/photo-1592899677977-9c10ca588bbd?w=600"
                        class="product-image"
                        alt="Smartphone"
                    >

                    <div class="card-body d-flex flex-column">
                        <h5 class="product-name">Smartphone</h5>

                        <p class="product-description">
                            Latest smartphone with powerful performance
                            and a beautiful display.
                        </p>

                        <p class="product-price">₹24,999</p>

                        <button class="btn btn-dark btn-cart mt-auto">
                            Add to Cart
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection