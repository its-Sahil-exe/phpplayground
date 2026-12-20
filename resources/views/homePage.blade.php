@extends('/shared/_Layout')

@section('body')
<!-- ================================================= -->
<!--                  PAGE HEADER                      -->
<!-- ================================================= -->
@section('Mainbody')    
<div class="container">

    <div class="page-header">

        <h1>
            Our Products
        </h1>

        <p class="text-muted">
            Discover our latest products and best deals.
        </p>

    </div>


    <!-- ================================================= -->
    <!--                  PRODUCT GRID                     -->
    <!-- ================================================= -->

    <div class="row g-4">


        <!-- PRODUCT 1 -->

        <div class="col-sm-6 col-lg-4 col-xl-3">

            <div class="card product-card">

                <img
                    src="https://images.unsplash.com/photo-1592899677977-9c10ca588bbd?w=600"
                    class="product-image"
                    alt="Smartphone">

                <div class="card-body d-flex flex-column">

                    <h5 class="product-name">
                        Smartphone
                    </h5>

                    <p class="product-description">
                        Latest smartphone with powerful performance
                        and a beautiful display.
                    </p>

                    <p class="product-price">
                        ₹24,999
                    </p>

                    <button
                        class="btn btn-dark btn-cart mt-auto">

                        Add to Cart

                    </button>

                </div>

            </div>

        </div>


        <!-- PRODUCT 2 -->

        <div class="col-sm-6 col-lg-4 col-xl-3">

            <div class="card product-card">

                <img
                    src="https://images.unsplash.com/photo-1542291026-7eec264c27ff?w=600"
                    class="product-image"
                    alt="Shoes">

                <div class="card-body d-flex flex-column">

                    <h5 class="product-name">
                        Running Shoes
                    </h5>

                    <p class="product-description">
                        Comfortable and lightweight running shoes
                        for everyday use.
                    </p>

                    <p class="product-price">
                        ₹2,499
                    </p>

                    <button
                        class="btn btn-dark btn-cart mt-auto">

                        Add to Cart

                    </button>

                </div>

            </div>

        </div>


        <!-- PRODUCT 3 -->

        <div class="col-sm-6 col-lg-4 col-xl-3">

            <div class="card product-card">

                <img
                    src="https://images.unsplash.com/photo-1505740420928-5e560c06d30e?w=600"
                    class="product-image"
                    alt="Headphones">

                <div class="card-body d-flex flex-column">

                    <h5 class="product-name">
                        Wireless Headphones
                    </h5>

                    <p class="product-description">
                        Enjoy high-quality sound with comfortable
                        wireless headphones.
                    </p>

                    <p class="product-price">
                        ₹3,499
                    </p>

                    <button
                        class="btn btn-dark btn-cart mt-auto">

                        Add to Cart

                    </button>

                </div>

            </div>

        </div>


        <!-- PRODUCT 4 -->

        <div class="col-sm-6 col-lg-4 col-xl-3">

            <div class="card product-card">

                <img
                    src="https://images.unsplash.com/photo-1523275335684-37898b6baf30?w=600"
                    class="product-image"
                    alt="Smart Watch">

                <div class="card-body d-flex flex-column">

                    <h5 class="product-name">
                        Smart Watch
                    </h5>

                    <p class="product-description">
                        Track your fitness, notifications and
                        daily activities.
                    </p>

                    <p class="product-price">
                        ₹4,999
                    </p>

                    <button
                        class="btn btn-dark btn-cart mt-auto">

                        Add to Cart

                    </button>

                </div>

            </div>

        </div>


        <!-- PRODUCT 5 -->

        <div class="col-sm-6 col-lg-4 col-xl-3">

            <div class="card product-card">

                <img
                    src="https://images.unsplash.com/photo-1551488831-00ddcb6c6bd3?w=600"
                    class="product-image"
                    alt="T Shirt">

                <div class="card-body d-flex flex-column">

                    <h5 class="product-name">
                        Casual T-Shirt
                    </h5>

                    <p class="product-description">
                        Comfortable cotton T-shirt suitable
                        for everyday wear.
                    </p>

                    <p class="product-price">
                        ₹799
                    </p>

                    <button
                        class="btn btn-dark btn-cart mt-auto">

                        Add to Cart

                    </button>

                </div>

            </div>

        </div>


        <!-- PRODUCT 6 -->

        <div class="col-sm-6 col-lg-4 col-xl-3">

            <div class="card product-card">

                <img
                    src="https://images.unsplash.com/photo-1519947486511-46149fa0a254?w=600"
                    class="product-image"
                    alt="Backpack">

                <div class="card-body d-flex flex-column">

                    <h5 class="product-name">
                        Travel Backpack
                    </h5>

                    <p class="product-description">
                        Spacious and durable backpack for
                        travel and daily use.
                    </p>

                    <p class="product-price">
                        ₹1,499
                    </p>

                    <button
                        class="btn btn-dark btn-cart mt-auto">

                        Add to Cart

                    </button>

                </div>

            </div>

        </div>


        <!-- PRODUCT 7 -->

        <div class="col-sm-6 col-lg-4 col-xl-3">

            <div class="card product-card">

                <img
                    src="https://images.unsplash.com/photo-1593784991095-a205069470b6?w=600"
                    class="product-image"
                    alt="Television">

                <div class="card-body d-flex flex-column">

                    <h5 class="product-name">
                        Smart TV
                    </h5>

                    <p class="product-description">
                        Experience movies and entertainment
                        on a stunning smart display.
                    </p>

                    <p class="product-price">
                        ₹32,999
                    </p>

                    <button
                        class="btn btn-dark btn-cart mt-auto">

                        Add to Cart

                    </button>

                </div>

            </div>

        </div>


        <!-- PRODUCT 8 -->

        <div class="col-sm-6 col-lg-4 col-xl-3">

            <div class="card product-card">

                <img
                    src="https://images.unsplash.com/photo-1546435770-a3e426bf472b?w=600"
                    class="product-image"
                    alt="Gaming Headset">

                <div class="card-body d-flex flex-column">

                    <h5 class="product-name">
                        Gaming Headset
                    </h5>

                    <p class="product-description">
                        Immersive audio experience designed
                        for gaming and entertainment.
                    </p>

                    <p class="product-price">
                        ₹2,999
                    </p>

                    <button
                        class="btn btn-dark btn-cart mt-auto">

                        Add to Cart

                    </button>

                </div>

            </div>

        </div>

    </div>

</div>
@endsection