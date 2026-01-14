<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin Panel') | Kopi Ketjeh</title>

    {{-- Tailwind (Tetap biarkan jika Anda menggunakannya di bagian lain) --}}
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    {{-- Font Awesome (Wajib di atas CSS Custom agar ikon terbaca) --}}
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">

    {{-- CSS CUSTOM ADMIN --}}
    <link rel="stylesheet" href="{{ asset('assets/css/admin-custom.css') }}">
    
    @stack('extra-css')
</head>

<body class="bg-gray-100 font-sans">

    @include('layouts.admin-navbar')
    
    <main class="main-content container mx-auto px-4 py-6">
        @yield('content')
    </main>

    @stack('extra-js')
</body>
</html>