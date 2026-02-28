<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>AdInsight AI | {{ __('Elite Ads Intelligence') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link href="https://fonts.bunny.net/css?family=figtree:400,600&display=swap" rel="stylesheet" />
</head>

<body class="antialiased bg-slate-950 text-white font-sans">

    <nav class="flex justify-between items-center px-8 py-6 max-w-7xl mx-auto">
        <div class="text-2xl font-bold bg-gradient-to-r from-blue-400 to-indigo-500 bg-clip-text text-transparent">
            AdInsight <span class="text-white">AI</span>
        </div>

        <div class="flex items-center gap-8">
            <div class="flex items-center gap-2 bg-slate-900 px-3 py-1 rounded-full border border-slate-800 text-xs">
                <a href="{{ route('lang.switch', 'en') }}" class="{{ app()->getLocale() == 'en' ? 'text-blue-400 font-bold' : 'text-slate-500' }}">EN</a>
                <span class="text-slate-700">|</span>
                <a href="{{ route('lang.switch', 'es') }}" class="{{ app()->getLocale() == 'es' ? 'text-blue-400 font-bold' : 'text-slate-500' }}">ES</a>
            </div>

            @if (Route::has('login'))
            <div class="flex items-center gap-6">
                @auth
                <a href="{{ url('/dashboard') }}" class="px-6 py-2.5 text-sm font-bold text-white bg-indigo-600 rounded-full shadow-lg shadow-indigo-500/30 hover:bg-indigo-700 hover:shadow-indigo-500/50 transition-all duration-300 transform hover:-translate-y-0.5">
                    {{ __('Dashboard') }}
                </a>
                @else
                <a href="{{ route('login') }}" class="text-sm font-semibold text-slate-600 dark:text-slate-400 hover:text-indigo-600 dark:hover:text-white transition-colors">
                    {{ __('Log in') }}
                </a>

                @if (Route::has('register'))
                <a href="{{ route('register') }}" class="px-6 py-2.5 text-sm font-bold text-white bg-indigo-600 rounded-full shadow-lg shadow-indigo-500/40 hover:bg-indigo-700 hover:shadow-indigo-500/60 transition-all duration-300 transform hover:-translate-y-0.5 active:scale-95">
                    {{ __('Get Started') }}
                </a>
                @endif
                @endauth
            </div>
            @endif
        </div>
    </nav>

    <header class="max-w-7xl mx-auto px-8 py-24 text-center">
        <h1 class="text-6xl md:text-8xl font-extrabold tracking-tighter mb-8">
            {{ __('Scale your Ads with') }} <br>
            <span class="text-blue-500">{{ __('Artificial Intelligence') }}</span>
        </h1>
        <p class="text-slate-400 text-xl max-w-2xl mx-auto mb-10">
            {{ __('Transform raw data into strategic decisions. Our multi-model AI analyzes your ROAS and generates executive reports in seconds.') }}
        </p>
        <div class="flex justify-center gap-4">
            <a href="{{ route('register') }}" class="bg-white text-black px-8 py-4 rounded-xl font-bold text-lg hover:bg-slate-200 transition">
                {{ __('Start Free Analysis') }}
            </a>
        </div>
    </header>

    <section class="max-w-7xl mx-auto px-8 py-20 border-t border-slate-900">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-12">
            <div class="p-8 bg-slate-900/50 rounded-3xl border border-slate-800">
                <div class="w-12 h-12 bg-blue-500/10 rounded-xl flex items-center justify-center mb-6">
                    <svg class="w-6 h-6 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                    </svg>
                </div>
                <h3 class="text-xl font-bold mb-4">{{ __('Instant Insights') }}</h3>
                <p class="text-slate-400 leading-relaxed">{{ __('Powered by Gemini 1.5 Flash and Llama 3 for ultra-fast, high-precision performance marketing analysis.') }}</p>
            </div>

            <div class="p-8 bg-slate-900/50 rounded-3xl border border-slate-800">
                <div class="w-12 h-12 bg-indigo-500/10 rounded-xl flex items-center justify-center mb-6">
                    <svg class="w-6 h-6 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                    </svg>
                </div>
                <h3 class="text-xl font-bold mb-4">{{ __('Executive Reports') }}</h3>
                <p class="text-slate-400 leading-relaxed">{{ __('Download professional PDF reports ready for board meetings or client presentations with one click.') }}</p>
            </div>

            <div class="p-8 bg-slate-900/50 rounded-3xl border border-slate-800">
                <div class="w-12 h-12 bg-emerald-500/10 rounded-xl flex items-center justify-center mb-6">
                    <svg class="w-6 h-6 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 01-9 9m9-9a9 9 0 00-9-9m9 9H3m9 9a9 9 0 01-9-9m9 9c1.657 0 3-4.03 3-9s-1.343-9-3-9m0 18c-1.657 0-3-4.03-3-9s1.343-9 3-9m-9 9a9 9 0 019-9"></path>
                    </svg>
                </div>
                <h3 class="text-xl font-bold mb-4">{{ __('Global Ready') }}</h3>
                <p class="text-slate-400 leading-relaxed">{{ __('Full i18n support. Manage your international accounts in English or Spanish seamlessly.') }}</p>
            </div>
        </div>
    </section>

    <footer class="text-center py-20 text-slate-600 text-sm border-t border-slate-900">
        <p>© {{ date('Y') }} AdInsight AI. Built for Performance Hackers.</p>
    </footer>

</body>

</html>