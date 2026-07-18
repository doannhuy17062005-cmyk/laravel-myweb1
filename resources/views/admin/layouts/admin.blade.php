<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'My Web')</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <!-- Summernote CSS -->
    <link href="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-lite.min.css" rel="stylesheet">
    <!-- SweetAlert2 CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11.7.32/dist/sweetalert2.min.css">
    
    @stack('styles')
</head>

<body>
    <div class="container-fluid">
        <div class="row min-vh-100">

            {{-- SIDEBAR --}}
            <div class="col-md-2 bg-dark text-white p-0">
                @include('admin._partials.sidebar')
            </div>

            {{-- RIGHT CONTENT --}}
            <div class="col-md-10 d-flex flex-column p-0">

                {{-- HEADER --}}
                <div class="border-bottom bg-white">
                    @include('admin._partials.header')
                </div>

                {{-- MAIN CONTENT --}}
                <main class="bg-light p-3" style="flex-grow: 1;">
                    @yield('content')
                </main>

                {{-- FOOTER --}}
                <footer class="bg-dark text-white text-center py-2">
                    @include('admin._partials.footer')
                </footer>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <!-- jQuery (required for Summernote) -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <!-- Summernote JS -->
    <script src="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-lite.min.js"></script>
    <!-- SweetAlert2 JS -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.7.32/dist/sweetalert2.all.min.js"></script>

    @stack('scripts')
</body>

</html>