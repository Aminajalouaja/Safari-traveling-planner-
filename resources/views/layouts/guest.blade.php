<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans text-gray-900 antialiased">
        <div class="min-h-screen flex flex-col sm:justify-center items-center pt-6 sm:pt-0 bg-gray-100">
            <div>
                <a href="/" style="display: flex; align-items: center; gap: 10px; text-decoration: none; justify-content: center;">
                    <svg viewBox="0 0 200 200" width="50" height="50" style="filter: drop-shadow(0 2px 4px rgba(0,0,0,0.15));" xmlns="http://www.w3.org/2000/svg">
                        <polygon points="100,10 128,75 198,75 142,120 163,188 100,147 37,188 58,120 2,75 72,75" fill="#8dfb3b" />
                        <path d="M 65,115 L 100,70 L 135,115" stroke="#1f2937" stroke-width="16" stroke-linecap="round" stroke-linejoin="round" fill="none" />
                    </svg>
                    <span style="font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif; font-weight: 900; letter-spacing: 0.05em; font-size: 1.75rem; color: #0f172a; text-transform: uppercase;">Safari</span>
                </a>
            </div>

            <div class="w-full sm:max-w-md mt-6 px-6 py-4 bg-white shadow-md overflow-hidden sm:rounded-lg">
                {{ $slot }}
            </div>
        </div>
    </body>
</html>
