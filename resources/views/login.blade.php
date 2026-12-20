@extends('/shared/_Layout')
@section('body')
<style>

        body {
            background-color: #f5f6f8;
            min-height: 100vh;
        }

        /* Navbar */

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

        /* Account Dropdown */

        .account-dropdown {
            min-width: 210px;
            border: none;
            border-radius: 10px;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.15);
            padding: 8px;
        }

        .account-dropdown .dropdown-item {
            padding: 10px 12px;
            border-radius: 6px;
        }

        .account-dropdown .dropdown-item:hover {
            background-color: #f1f3f5;
        }

        .logout {
            color: #dc3545;
        }

        .logout:hover {
            color: #bb2d3b;
        }

        /* Login Section */

        .login-container {
            min-height: calc(100vh - 72px);
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 30px 15px;
        }

        .login-card {
            width: 100%;
            max-width: 430px;
            background: white;
            padding: 35px;
            border-radius: 15px;
            box-shadow: 0 8px 30px rgba(0, 0, 0, 0.10);
        }

        .login-title {
            font-weight: 700;
            text-align: center;
        }

        .login-subtitle {
            text-align: center;
            color: #6c757d;
            margin-bottom: 30px;
        }

        .form-control {
            height: 48px;
            border-radius: 8px;
        }

        .login-btn {
            height: 48px;
            border-radius: 8px;
            font-weight: 600;
        }

        .register {
            text-align: center;
            margin-top: 25px;
        }

    </style>
<!-- ================= LOGIN ================= -->

<div class="login-container">

    <div class="login-card">

        <h2 class="login-title">
            Welcome Back
        </h2>

        <p class="login-subtitle">
            Login to your {{ env('APP_NAME') }} account
        </p>

        <form action="{{route('login')}}" method="post">
        <!-- Email -->

        <div class="mb-3">

            <label for="email" class="form-label">
                Email Address
            </label>

            <input
                type="email"
                id="email"
                name="email"
                class="form-control"
                placeholder="Enter your email">

        </div>


        <!-- Password -->

        <div class="mb-3">

            <div class="d-flex justify-content-between">

                <label for="password" class="form-label">
                    Password
                </label>

                <a href="#" class="text-decoration-none">
                    Forgot Password?
                </a>

            </div>

            <input
                type="password"
                id="password"
                class="form-control"
                name="password"
                placeholder="Enter your password">

        </div>


        <!-- Remember -->

        <div class="form-check mb-4">

            <input
                type="checkbox"
                class="form-check-input"
                id="remember">

            <label
                class="form-check-label"
                for="remember">

                Remember me

            </label>

        </div>


        <!-- Login -->
    @csrf
        <button
            type="submit"
            class="btn btn-dark w-100 login-btn">

            Login

        </button>
</form>

        <!-- Register -->

        <div class="register">

            <span class="text-muted">
                Don't have an account?
            </span>

            <a
                href="#"
                class="text-decoration-none fw-semibold">

                Create Account

            </a>

        </div>

    </div>

</div>
@endsection