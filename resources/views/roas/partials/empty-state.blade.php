<div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-xl p-12 text-center border border-gray-100 dark:border-gray-700">
    <div class="flex justify-center mb-6">
        <div class="p-4 bg-indigo-100 dark:bg-indigo-900 rounded-full animate-bounce">
            <svg class="w-12 h-12 text-indigo-600 dark:text-indigo-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
            </svg>
        </div>
    </div>
    
    <h3 class="text-2xl font-bold text-gray-900 dark:text-white mb-2">
        {{ __('No hay datos de Ads todavía') }}
    </h3>
    
    <p class="text-gray-600 dark:text-gray-400 max-w-sm mx-auto mb-8">
        {{ __('Sube tu primer archivo CSV para empezar a trackear el ROAS, CPA y el rendimiento de tus campañas de forma inteligente.') }}
    </p>

    <div class="flex justify-center gap-4">
        <a href="{{ route('roas.index') }}" class="inline-flex items-center px-6 py-3 bg-indigo-600 border border-transparent rounded-lg font-bold text-sm text-white hover:bg-indigo-700 transition duration-150 shadow-lg hover:shadow-indigo-500/50">
            🚀 {{ __('Comenzar Importación') }}
        </a>
    </div>
</div>