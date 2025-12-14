<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title')</title>

    <!-- Fonts -->
    <link rel="dns-prefetch" href="//fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=Nunito" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Lobster&display=swap" rel="stylesheet">

    <!-- Scripts -->
    @vite(['resources/sass/app.scss', 'resources/js/app.js'])

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-icons/1.4.1/font/bootstrap-icons.min.css">


    <style>
        .restaurant-name{
            font-family: 'Lobster', cursive;
        }
        
        .navbar-nav-center {
            position:absolute;
            left: 50%;
            transform: translateX(-50%);
        }

        .hover-effect:hover {
            color: #CC163A !important;
            background-color: #ffffff; 
            transition: all 0.3s ease-in-out;
        }

        .nav-link.active {
            color: #CC163A !important;
            background-color: #fff;
        }

        nav{
            color:white  !important;
        }

        
        .social-links a { 
            color: white; 
            font-size: 20px; 
            margin-right: 15px; 
        } 
        
        .social-links a:hover { 
            color: #1abc9c; 
        }

        
    </style>
</head>
<body>
    <header id="app" class="header sticky-top align-items-center">
        <nav class="navbar navbar-expand-md navbar-light shadow-sm" style="background-color: #CC163A">
            <div class="container position-relative d-flex align-items-center justify-content-between">
                <a class="navbar-brand mb-0 fs-3 d-flex fw-bold restaurant-name" href="{{ url('/') }}">
                    <img src="/storage/assets/Logo.png" alt="" width="50" height="50" class="d-inline-block align-next-top">
                    CuantiN
                </a>
                <!-- Toggle button for mobile view -->
                <div class="d-flex ms-auto">
                    <button class="navbar-toggler ms-3 me-3" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="{{ __('Toggle navigation') }}">
                        <span class="navbar-toggler-icon"></span>
                    </button>
                </div>
                <div class="collapse navbar-collapse justify-content-center order-3 order-lg-1" id="navbarSupportedContent">
                    <!-- Middle side of navbar -->
                    <ul class="navbar-nav mb-2 mb-lg-0">
                        @guest
                        <li class="nav-item fw-bold">
                            <a class="nav-link text-white mx-4 hover-effect rounded-pill text-center" href="/home">Home</a>
                        </li>
                        <li class="nav-item fw-bold">
                            <a class="nav-link text-white mx-4 hover-effect rounded-pill text-center" href="/menu">Menu</a>
                        </li>
                        <li class="nav-item fw-bold">
                            <a class="nav-link text-white mx-4 hover-effect rounded-pill text-center" href="/outlets">Outlets</a>
                        </li>
                        @endguest
                        @auth
                        <li class="nav-item fw-bold">
                            <a class="nav-link text-white mx-4 hover-effect rounded-pill text-center" href="/home">Home</a>
                        </li>
                        <li class="nav-item fw-bold">
                            <a class="nav-link text-white mx-4 hover-effect rounded-pill text-center" href="/menu">Menu</a>
                        </li>
                        <li class="nav-item fw-bold">
                            <a class="nav-link text-white mx-4 hover-effect rounded-pill text-center" href="/outlets">Outlets</a>
                        </li>
                        @if (Auth::user()->role === 'admin')
                        <li class="nav-item fw-bold">
                            <a class="nav-link text-white mx-4 hover-effect rounded-pill text-center" href="/menu/add">Add Menu</a>
                        </li>
                        <li class="nav-item fw-bold">
                            <a class="nav-link text-white mx-4 hover-effect rounded-pill text-center" href="/outlets/add">Add Outlet</a>
                        </li>
                        <li class="nav-item fw-bold">
                            <a class="nav-link text-white mx-4 hover-effect rounded-pill text-center" href="/bookings">Bookings</a>
                        </li>
                        @endif
                        @if (Auth::user()->role === 'member')
                        <li class="nav-item fw-bold">
                            <a class="nav-link text-white mx-4 hover-effect rounded-pill text-center" href="/bookings">Bookings</a>
                        </li>
                        @endif
                    </ul>
                    @endauth
                </div>
                <!-- Right side of navbar for desktop -->
                <ul class="navbar-nav d-none d-lg-flex order-2">
                    <!-- Authentication Links -->
                    @guest
                    <li class="nav-item dropdown">
                        <a id="navbarDropdown" class="nav-link dropdown-toggle fw-bold" href="#" role="button" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false" v-pre style="color:white  !important"> Guest </a>
                        <div class="dropdown-menu dropdown-menu-end" aria-labelledby="navbarDropdown">
                            @if (Route::has('login'))
                            <a class="dropdown-item fw-bold" href="{{ route('login') }}">{{ __('Login') }}</a>
                            @endif
                            @if (Route::has('register'))
                            <a class="dropdown-item fw-bold" href="{{ route('register') }}">{{ __('Register') }}</a>
                            @endif
                        </div>
                    </li>
                    @else
                    <li class="nav-item dropdown">
                        <a id="navbarDropdown" class="nav-link dropdown-toggle fw-bold" href="#" role="button" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false" v-pre style="color:white  !important"> {{ Auth::user()->name }} </a>
                        <div class="dropdown-menu dropdown-menu-end" aria-labelledby="navbarDropdown">
                            <a class="dropdown-item fw-bold" href="{{ route('profile.show') }}">Profile</a>
                            <a class="dropdown-item fw-bold" href="{{ route('logout') }}" onclick="event.preventDefault(); document.getElementById('logout-form').submit();"> {{ __('Logout') }} </a>
                        </div>
                        <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                            @csrf
                        </form>
                    </li>
                    @endguest
                </ul>
                <!-- Right side of navbar for mobile view -->
                <ul class="navbar-nav d-lg-none order-2">
                    <!-- Authentication Links -->
                    @guest
                    <li class="nav-item dropdown">
                        <a id="navbarDropdown" class="nav-link dropdown-toggle fw-bold" href="#" role="button" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false" v-pre> Guest </a>
                        <div class="dropdown-menu dropdown-menu-end" aria-labelledby="navbarDropdown">
                            @if (Route::has('login'))
                            <a class="dropdown-item fw-bold" href="{{ route('login') }}">{{ __('Login') }}</a>
                            @endif
                            @if (Route::has('register'))
                            <a class="dropdown-item fw-bold" href="{{ route('register') }}">{{ __('Register') }} </a>
                            @endif
                        </div>
                    </li>
                    @else
                    <li class="nav-item dropdown">
                        <a id="navbarDropdown" class="nav-link dropdown-toggle fw-bold" href="#" role="button" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false" v-pre> {{ Auth::user()->name }} </a>
                        <div class="dropdown-menu dropdown-menu-end" aria-labelledby="navbarDropdown">
                            <a class="dropdown-item fw-bold" href="{{ route('profile.show') }}">Profile</a>
                            <a class="dropdown-item fw-bold" href="{{ route('logout') }}" onclick="event.preventDefault(); document.getElementById('logout-form').submit();"> {{ __('Logout') }} </a>
                        </div>
                        <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                            @csrf
                        </form>
                    </li>
                    @endguest
                </ul>
            </div>
        </nav>
    </header>
    <main>
        @yield('content')
    </main>
    
    <footer class="footer bg-dark text-white py-4">
        <div class="container footer-top">
            <div class="row gy-4 gx-3">
                <div class="col-md-6 col-lg-4 mb-4">
                    <h5>About Us</h5>
                    <p style="text-align: justify;">CuantiN is dedicated to providing the best dining experience with our diverse menu and welcoming outlets.</p>
                </div>
                <div class="col-md-6 col-lg-4 mb-4">
                    <h5>Contact</h5>
                    <p>Email: cuantin@restaurant.com</p>
                    <p>Phone: (62) 852-18291928</p>
                </div>
                <div class="col-md-6 col-lg-4 mb-4">
                    <h5>Follow Us</h5>
                    <div class="social-links d-flex">
                        <a href=""><i class="bi bi-facebook"></i></a> 
                        <a href=""><i class="bi bi-instagram"></i></a> 
                        <a href=""><i class="bi bi-twitter"></i></a>
                    </div>
                </div>
            </div>

            <div class="container copyright text-center mt-4">
                <p>&copy; <span>Copyright</span> <strong class="px-1 sitename"> CuantiN</strong> <br><span>All Rights Reserved</span></p>
            </div>
        </div>
    </footer>

</body>


</html>
