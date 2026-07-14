<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Client')</title>

    <meta name="csrf-token" content="{{ csrf_token() }}">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="client-page">
    @include('client.partials.header')
    @include('client.partials.navbar')

    <main class="container my-4">
        <div id="cart-message"></div>

        @yield('content')
    </main>

    @include('client.partials.footer')
</body>

</html>