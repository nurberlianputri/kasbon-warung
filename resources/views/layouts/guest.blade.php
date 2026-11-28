<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=plus-jakarta-sans:400,500,600,700,800&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased">
        <div class="min-h-screen flex flex-col items-center justify-center px-4 py-10"
             style="background: radial-gradient(1100px 560px at 8% -8%, #dbe7fd 0%, transparent 60%), radial-gradient(900px 500px at 100% 108%, #c9dafb 0%, transparent 55%), #f2f6fd;">

            <div class="text-center">
                <a href="/" class="inline-block">
                    <x-application-logo class="h-16 w-16 mx-auto" />
                </a>
                <h1 class="mt-4 text-2xl font-extrabold" style="color: #0f2a63;">Kasbon Warung</h1>
                <p class="mt-1 text-sm" style="color: #64749a;">Catat utang pelanggan dengan rapi</p>
            </div>

            <div class="w-full sm:max-w-md mt-6 px-7 py-7 bg-white overflow-hidden"
                 style="border-radius: 20px; border: 1px solid #e1ebfe; box-shadow: 0 24px 50px -22px rgba(18, 58, 145, 0.4);">
                {{ $slot }}
            </div>

            <p class="mt-6 text-xs" style="color: #64749a;">&copy; {{ date('Y') }} Sistem Pencatatan Kasbon Warung</p>
        </div>
    </body>
</html>