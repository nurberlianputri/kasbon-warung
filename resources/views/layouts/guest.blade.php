<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=plus-jakarta-sans:400,500,600,700,800|bricolage-grotesque:700,800&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased">
        <div class="min-h-screen flex flex-col items-center justify-center px-4 py-10"
             style="background: radial-gradient(700px 420px at 92% 6%, rgba(245,169,18,0.35) 0%, transparent 60%), radial-gradient(760px 520px at 4% 100%, rgba(38,163,150,0.45) 0%, transparent 60%), linear-gradient(160deg, #0f3a35 0%, #0a2623 100%);">

            <div class="text-center">
                <a href="/" class="inline-block">
                    <x-application-logo class="h-16 w-16 mx-auto" />
                </a>
                <h1 class="mt-4 text-3xl font-extrabold" style="color: #ffffff; font-family: 'Bricolage Grotesque', 'Plus Jakarta Sans', sans-serif; letter-spacing: -0.02em;">Kasbon Warung</h1>
                <p class="mt-1 text-sm" style="color: #a9cbc5;">Catat utang pelanggan dengan rapi</p>
            </div>

            <div class="w-full sm:max-w-md mt-6 px-7 py-7 bg-white overflow-hidden"
                 style="border-radius: 24px; border-top: 6px solid #f5a912; box-shadow: 0 30px 60px -24px rgba(0, 0, 0, 0.6);">
                {{ $slot }}
            </div>

            <p class="mt-6 text-xs" style="color: #86b3ab;">&copy; {{ date('Y') }} Sistem Pencatatan Kasbon Warung</p>
        </div>
    </body>
</html>