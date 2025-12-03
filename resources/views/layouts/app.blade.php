<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <!-- Icon -->
        <link href="https://cdn.jsdelivr.net/npm/remixicon@4.3.0/fonts/remixicon.css" rel="stylesheet"/>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Inter:wght@100..900&display=swap" rel="stylesheet">

        <style>
            .shadowCard {
                box-shadow: -3px 5px 4px rgba(0, 0, 0, 0.25);
            }
        </style>

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>

    <body class="font-sans antialiased">
        @include('layouts.sidebar')

        <!-- CONTENT WRAPPER -->
        <div class="min-h-screen bg-gray-100 pt-20 transition-all duration-300 md:pt-10 ml-0
            {{ Str::contains(Route::currentRouteName(), ['create', 'edit', 'show']) ? '' : ' md:ml-64' }}">

            @isset($header)
                <header class="bg-white rounded-xl font-inter shadowCard 
                {{ Str::contains(Route::currentRouteName(), ['create', 'edit', 'show']) ? 'mx-14' : ' mx-8' }}">
                    <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
                        {{ $header }}
                    </div>
                </header>
            @endisset

            <main class="mt-4 md:mt-6 px-4 md:px-0">
                {{ $slot }}
            </main>

            @include('layouts.footer')
        </div>
    </body>
</html>
