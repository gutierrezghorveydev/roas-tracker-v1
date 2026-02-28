<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Strategic AI') }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        [x-cloak] {
            display: none !important;
        }

        html {
            /* Ajusta este valor (ej. 100px o 150px) según el alto de tu navbar */
            scroll-behavior: smooth;
            scroll-padding-top: 120px;
        }
    </style>
</head>

<body class="font-sans antialiased">
    <div class="min-h-screen bg-gray-100 dark:bg-gray-900">
        @include('layouts.navigation')

        <!-- Page Heading -->
        @isset($header)
        <header class="bg-white dark:bg-gray-800 shadow">
            <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8 flex justify-between items-center">
                <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
                    {{ $header }}
                </h2>

                <div class="flex items-center space-x-2 bg-gray-100 dark:bg-slate-900/50 p-1 rounded-lg border border-gray-300 dark:border-slate-700">
                    <a href="{{ route('lang.switch', 'en') }}"
                        class="px-3 py-1 rounded-md text-xs font-bold transition-all {{ app()->getLocale() == 'en' ? 'bg-blue-600 text-white' : 'text-gray-500 hover:text-blue-600' }}">
                        EN
                    </a>
                    <span class="text-gray-400">|</span>
                    <a href="{{ route('lang.switch', 'es') }}"
                        class="px-3 py-1 rounded-md text-xs font-bold transition-all {{ app()->getLocale() == 'es' ? 'bg-blue-600 text-white' : 'text-gray-500 hover:text-blue-600' }}">
                        ES
                    </a>
                </div>
            </div>
        </header>
        @endisset

        <!-- Page Content -->
        <main>
            {{ $slot }}
        </main>
    </div>

</body>

</html>