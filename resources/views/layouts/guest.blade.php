<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Kopi Ketjeh</title>

    <!-- Font -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=poppins:300,400,500,600&display=swap" rel="stylesheet" />

    <!-- Assets -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body style="background: linear-gradient(135deg, #2d1806 0%, #4b280a 50%, #6d3d14 100%);" 
      class="min-h-screen flex items-center justify-center font-[Poppins]">

    <!-- AUTH CARD (FIX SIZE) -->
    <div
        class="
            w-full max-w-[420px]
            bg-white
            rounded-[24px]
            shadow-[0_30px_80px_rgba(0,0,0,0.25)]
            px-10 py-10
        "
    >
        {{ $slot }}
    </div>

</body>
</html>
