<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }} @isset($title) - {{ $title }} @endisset</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />
        
        <!-- Font Awesome -->
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />

        <!-- Bootstrap CSS -->
        <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/css/bootstrap.min.css" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased">
        <!-- Navigation -->
        @include('layouts.navigation')

        <!-- Page Content -->
        <div class="page-wrapper">
            <!-- Page Heading -->
            @isset($header)
                <header class="bg-white shadow-sm border-bottom py-4">
                    <div class="container-lg px-4">
                        {{ $header }}
                    </div>
                </header>
            @endisset

            <!-- Main Content -->
            <main class="py-5 px-4">
                <div class="container-lg">
                    @yield('content')
                </div>
            </main>

            <!-- Footer -->
            <footer class="bg-dark text-white py-5 mt-5">
                <div class="container-lg px-4">
                    <div class="row">
                        <div class="col-md-4 mb-4 mb-md-0">
                            <h5 class="mb-3">About Us</h5>
                            <p class="text-muted">Your trusted online shopping destination for quality products at great prices.</p>
                        </div>
                        <div class="col-md-4 mb-4 mb-md-0">
                            <h5 class="mb-3">Quick Links</h5>
                            <ul class="list-unstyled text-muted">
                                <li class="mb-2"><a href="/products" class="text-decoration-none text-muted hover-link">Products</a></li>
                                <li class="mb-2"><a href="/orders" class="text-decoration-none text-muted hover-link">My Orders</a></li>
                                <li><a href="/contact" class="text-decoration-none text-muted hover-link">Contact Us</a></li>
                            </ul>
                        </div>
                        <div class="col-md-4">
                            <h5 class="mb-3">Follow Us</h5>
                            <div class="text-muted">
                                <a href="#" class="text-decoration-none text-muted me-3 hover-link"><i class="fab fa-facebook"></i></a>
                                <a href="#" class="text-decoration-none text-muted me-3 hover-link"><i class="fab fa-twitter"></i></a>
                                <a href="#" class="text-decoration-none text-muted hover-link"><i class="fab fa-instagram"></i></a>
                            </div>
                        </div>
                    </div>
                    <hr class="bg-secondary">
                    <div class="text-center text-muted">
                        <p class="mb-0">&copy; {{ date('Y') }} {{ config('app.name') }}. All rights reserved.</p>
                    </div>
                </div>
            </footer>
        </div>

        <!-- Bootstrap JS -->
        <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>
    </body>
</html>
