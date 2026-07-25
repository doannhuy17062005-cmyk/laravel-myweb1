<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'MyWeb - Son Môi Chính Hãng')</title>

    <meta name="csrf-token" content="{{ csrf_token() }}">

    <!-- FontAwesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
    
    <!-- Slick Slider -->
    <link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick.css"/>
    <link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick-theme.css"/>
    
    <!-- SweetAlert2 -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11.7.32/dist/sweetalert2.min.css">
    
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
    <style>
        /* Pink Theme Overrides */
        :root {
            --theme-pink: #ff6b81; /* Fresh pink */
            --theme-pink-hover: #ff4757;
        }
        
        .text-theme-pink {
            color: var(--theme-pink) !important;
        }
        
        .bg-theme-pink {
            background-color: var(--theme-pink) !important;
        }
        
        .btn-theme-pink {
            background-color: var(--theme-pink);
            color: #fff;
            border: none;
            transition: all 0.3s ease;
        }
        
        .btn-theme-pink:hover {
            background-color: var(--theme-pink-hover);
            color: #fff;
        }

        /* Override danger to pink for a softer look */
        .text-danger {
            color: var(--theme-pink) !important;
        }
        .bg-danger {
            background-color: var(--theme-pink) !important;
        }
        .btn-danger {
            background-color: var(--theme-pink);
            border-color: var(--theme-pink);
        }
        .btn-danger:hover {
            background-color: var(--theme-pink-hover);
            border-color: var(--theme-pink-hover);
        }
        .badge.bg-danger {
            background-color: var(--theme-pink) !important;
        }

        /* Pagination Pink Theme */
        .pagination {
            --bs-pagination-color: var(--theme-pink);
            --bs-pagination-active-bg: var(--theme-pink);
            --bs-pagination-active-border-color: var(--theme-pink);
            --bs-pagination-hover-color: var(--theme-pink-hover);
        }
        .page-link {
            color: var(--theme-pink);
        }
        .page-link:hover {
            color: var(--theme-pink-hover);
            background-color: #fff0f5;
            border-color: #dee2e6;
        }
        .page-item.active .page-link {
            background-color: var(--theme-pink);
            border-color: var(--theme-pink);
            color: white;
        }
    </style>

    @stack('styles')
</head>

<body class="client-page bg-light">
    @include('client.partials.header')
    @include('client.partials.navbar')

    <main class="container my-4 min-vh-100">
        <div id="cart-message"></div>

        @yield('content')
    </main>

    @include('client.partials.footer')

    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    
    <!-- Slick Slider -->
    <script type="text/javascript" src="https://cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick.min.js"></script>
    
    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.7.32/dist/sweetalert2.all.min.js"></script>

    @stack('scripts')
</body>

</html>