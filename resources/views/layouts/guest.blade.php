<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Digital Patrika</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />
    <link rel='shortcut icon' type='image/x-icon' href='/image/favicon.ico' />

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="font-sans text-gray-900 antialiased">
    <div class="min-h-screen flex items-center justify-center px-4 py-12">
        <div class="w-full max-w-md">
            <!-- Logo & Header -->
            <div class="flex flex-col items-center">
                <a href="{{ route('home') }}" class="mb-4">
                    <img src="{{ asset('image/logo.png') }}" alt="{{ config('app.name') }} Logo"
                        class="w-40 h-40 object-contain">
                </a>
            </div>

            <!-- Main Card -->
            <div class="bg-white shadow-xl shadow-gray-200/70 rounded-3xl overflow-hidden border border-gray-100">
                <div class="px-8 py-10">
                    {{ $slot }}
                </div>
            </div>

        </div>
    </div>
</body>

</html>
