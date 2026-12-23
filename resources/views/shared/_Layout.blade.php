<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>
        {{ENV('APP_NAME')}} || @yield('title')
    </title>
    <!-- Bootstrap 5 -->
    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css"
        rel="stylesheet">

    <style>

        body {
            background-color: #f5f6f8;
        }

        /* ================= NAVBAR ================= */

        .navbar {
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.10);
        }

        .brand {
            font-size: 24px;
            font-weight: 700;
        }

        .nav-link {
            margin: 0 5px;
        }

        /* ================= DROPDOWNS ================= */

        .custom-dropdown { 
            min-width: 210px;
            border: none;
            border-radius: 10px;
            padding: 8px;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.15);
        }

        .custom-dropdown .dropdown-item {
            padding: 10px 12px;
            border-radius: 6px;
        }

        .custom-dropdown .dropdown-item:hover {
            background-color: #f1f3f5;
        }

        .logout {
            color: #dc3545;
        }

        /* ================= PAGE HEADER ================= */

        .page-header {
            padding: 35px 0 20px;
        }

        .page-header h1 {
            font-weight: 700;
        }

        /* ================= PRODUCT CARD ================= */

        .product-card {
            border: none;
            border-radius: 12px;
            overflow: hidden;
            height: 100%;
            transition: 0.3s;
            box-shadow: 0 3px 12px rgba(0, 0, 0, 0.07);
        }

        .product-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.13);
        }

        .product-image {
            width: 100%;
            height: 230px;
            object-fit: cover;
        }

        .product-name {
            font-size: 19px;
            font-weight: 600;
        }

        .product-price {
            font-size: 21px;
            font-weight: 700;
        }

        .product-description {
            color: #6c757d;
            font-size: 14px;
        }

        .btn-cart {
            font-weight: 600;
        }

        /* ================= FOOTER ================= */

        footer {
            margin-top: 60px;
            padding: 25px 0;
            background-color: #212529;
            color: white;
            text-align: center;
        }

        .has-error{border:solid 1px red; color:red;}
    </style>

</head>


<body>


<!-- ================================================= -->
<!--                     NAVBAR                        -->
<!-- ================================================= -->

<nav class="navbar navbar-expand-lg navbar-dark bg-dark">

    <div class="container">


        <!-- LOGO -->

        <a class="navbar-brand brand" href="#">
            My Store
        </a>


        <!-- MOBILE BUTTON -->

        <button
            class="navbar-toggler"
            type="button"
            data-bs-toggle="collapse"
            data-bs-target="#navbarContent">

            <span class="navbar-toggler-icon"></span>

        </button>


        <!-- NAVBAR CONTENT -->

        <div class="collapse navbar-collapse" id="navbarContent">


            <!-- LEFT MENU -->

            <ul class="navbar-nav me-auto mb-2 mb-lg-0">


                <!-- HOME -->

                <li class="nav-item">

                    <a class="nav-link active" href="#">
                        Home
                    </a>

                </li>


                <!-- ================= PRODUCTS DROPDOWN ================= -->

                <li class="nav-item dropdown">

                    <a
                        class="nav-link dropdown-toggle"
                        href="#"
                        role="button"
                        data-bs-toggle="dropdown">

                        Products

                    </a>


                    <ul class="dropdown-menu custom-dropdown product-dropdown">

                        <li>
                            <a class="dropdown-item" href="" >
                                Products 1
                            </a>
                        </li>

                        <li>
                            <hr class="dropdown-divider">
                        </li>

                        <li>

                            <a class="dropdown-item fw-semibold"
                               href="{{route('allProducts')}}">

                                🛍️ View All Products

                            </a>

                        </li>

                    </ul>

                </li>


                <!-- ABOUT -->

                <li class="nav-item">

                    <a class="nav-link" href="#">
                        About
                    </a>

                </li>


                <!-- CONTACT -->

                <li class="nav-item">

                    <a class="nav-link" href="#">
                        Contact
                    </a>

                </li>

            </ul>


            <!-- SEARCH -->

            <form class="d-flex me-3">

                <input
                    class="form-control"
                    type="search"
                    placeholder="Search products...">

                <button
                    class="btn btn-light ms-2"
                    type="submit">

                    Search

                </button>

            </form>

            @if(Auth::check())
            <!-- ================= MY ACCOUNT DROPDOWN ================= -->
            <div class="dropdown">
                <button
                    class="btn btn-outline-light dropdown-toggle"
                    type="button"
                    data-bs-toggle="dropdown">
                    👤 My Account
                </button>
                <ul class="dropdown-menu dropdown-menu-end custom-dropdown">
                    <li>
                        <a class="dropdown-item" href="{{route('category')}}">
                            👤 Manage Category
                        </a>
                    </li>
                    <li>
                        <a class="dropdown-item" href="{{route('product')}}">
                            � Manage Products
                        </a>
                    </li>
                    <li>
                        <a class="dropdown-item" href="#">
                            ❤️ Wishlist
                        </a>
                    </li>
                    <li>
                        <a class="dropdown-item" href="#">
                            🛒 My Cart
                        </a>
                    </li>
                    <li>
                        <a class="dropdown-item" href="#">
                            📍 My Addresses
                        </a>
                    </li>
                    <li>
                        <a class="dropdown-item" href="#">
                            ⚙️ Account Settings
                        </a>
                    </li>
                    <li>
                        <hr class="dropdown-divider">
                    </li>
                    <li>
                        <form action="{{route('logout')}}" method="post">
                            @csrf
                            <button type="submit" class="dropdown-item logout">
                                🚪 Logout
                            </button>
                        </form>
                    </li>
                </ul>
            </div>
            @else
                <div class="dropdown">
                    <button
                        class="btn btn-outline-light dropdown-toggle"
                        type="button"
                        data-bs-toggle="dropdown">
                        👤 My Account
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end custom-dropdown">
                        <li>
                            <a class="dropdown-item" href="{{route('login')}}">
                                👤 Login
                            </a>
                        </li>
                    </ul>
                </div>
            @endif
        </div>

    </div>

</nav>
<div class="container">
    @if(Session::get('message'))
        <div class="alert alert-success alert-dismissible">
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            {{Session::get('message')}}
        </div>
    @endif

    @yield('body')
</div>  

<!-- ================================================= -->
<!--                    FOOTER                         -->
<!-- ================================================= -->

<footer>

    <div class="container">

        <p class="mb-0">
            © 2026 My Store. All Rights Reserved.
        </p>

    </div>

</footer>


<!-- Bootstrap JavaScript -->

<script
    src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js">
</script>
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
<script>
   
    $(document).ready(function() {
        $.ajax({
            url: "{{ route('getCategoryMenu') }}",
            type: "GET",
            dataType: "json",
            success: function(categories) {
                var dropdownMenu = $('.product-dropdown');
                dropdownMenu.empty(); // Clear existing menu items

                categories.forEach(function(category) {
                    var menuItem = $('<li><a class="dropdown-item" href="/viewcategory/' + category.id + '">' + category.c_name + '</a></li>');
                    dropdownMenu.append(menuItem);
                });
                var sepator = $('<li><hr class="dropdown-divider"></li>');
                var allProduct = $('<li><a class="dropdown-item fw-semibold" href="#">🛍️ View All Products</a></li>');
                dropdownMenu.append(sepator);
                dropdownMenu.append(allProduct);
            },
            error: function(xhr, status, error) {   
                console.error("Error fetching categories:", error);
            }
        });
    });
</script>

</body>

</html>