<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
                {{ __('Strategic Dashboard') }}
            </h2>

            @if($viewModel->hasData())&nbsp;
            <a href="{{ route('roas.index') }}" class="inline-flex items-center px-4 py-2 bg-indigo-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-indigo-700 transition">
                <span class="mr-1">+</span> {{ __('Import More') }}
            </a>
            @endif
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            {{-- Status Messages Area --}}
            <div class="mb-6">
                @include('roas.partials.alerts')
            </div>

            @if(!$viewModel->hasData())
                @include('roas.partials.empty-state')
            @else
                {{-- ACTIVE DASHBOARD --}}
                @include('roas.partials.stats')

                <div class="mb-8">
                    <x-roas-chart :data="$viewModel->getChartData()" />
                </div>

                {{-- AI Intelligence Tool --}}
                <div class="mb-10">
                    <x-ai-insights-tool :stats="$viewModel->getSummaryStats()" />
                </div>

                {{-- HISTORY SECTION --}}
                <div x-data="{ 
                        logs: [], 
                        async fetchHistory() { 
                            const response = await fetch('/ai/history');
                            this.logs = await response.json();
                        } 
                    }" x-init="fetchHistory()" @insight-generated.window="fetchHistory()" class="mt-12 border-t border-gray-700 pt-8">
                    
                    <h3 class="text-slate-500 text-xs font-bold uppercase tracking-widest mb-6 flex items-center gap-2">
                        <div class="w-1.5 h-1.5 bg-blue-500 rounded-full animate-pulse"></div>
                        {{ __('Analysis History') }}
                    </h3>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <template x-for="log in logs" :key="log.id">
                            <div class="bg-slate-900/40 border border-slate-800 p-5 rounded-2xl hover:border-blue-500/30 transition-all flex flex-col justify-between">
                                <div>
                                    <div class="flex justify-between items-center mb-3">
                                        <span class="text-[10px] font-mono text-blue-400 bg-blue-500/10 px-2 py-0.5 rounded" x-text="log.driver.toUpperCase()"></span>
                                        <span class="text-[10px] text-slate-500" x-text="new Date(log.created_at).toLocaleDateString()"></span>
                                    </div>
                                    <p class="text-sm text-slate-400 line-clamp-3 mb-4" x-text="log.content"></p>
                                </div>

                                <div class="flex justify-end pt-2">
                                    <a :href="'/ai/export/' + log.id" class="text-[10px] inline-flex items-center gap-2 text-slate-300 hover:text-white transition-colors bg-slate-800 hover:bg-slate-700 px-3 py-1.5 rounded-lg border border-slate-700">
                                        <svg class="w-3.5 h-3.5 text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                        </svg>
                                        {{ __('Generate PDF') }}
                                    </a>
                                </div>
                            </div>
                        </template>
                    </div>
                </div>

                {{-- TABLA CON ID CORRECTO PARA AJAX --}}
                <div id="table-container" class="mt-12 bg-white dark:bg-gray-800 shadow-sm sm:rounded-xl p-6 border border-gray-100 dark:border-gray-700">
                    @include('roas.partials.table')
                    <div class="mt-4 pagination-ajax">
                        {{ $viewModel->transactions()->links() }}
                    </div>
                </div>
            @endif
        </div>
    </div>

    <script>
        document.addEventListener('click', function(e) {
            // Buscamos si el clic fue en un link dentro del contenedor de paginación
            const link = e.target.closest('.pagination-ajax a');
            
            if (link) {
                e.preventDefault();
                const url = link.href;
                const container = document.querySelector('#table-container');

                // Feedback visual: opacidad y deshabilitar clics temporales
                container.style.opacity = '0.5';
                container.style.pointerEvents = 'none';

                fetch(url, {
                    headers: { 'X-Requested-With': 'XMLHttpRequest' }
                })
                .then(response => response.text())
                .then(html => {
                    const parser = new DOMParser();
                    const doc = parser.parseFromString(html, 'text/html');
                    const newContent = doc.querySelector('#table-container').innerHTML;

                    container.innerHTML = newContent;
                    container.style.opacity = '1';
                    container.style.pointerEvents = 'auto';

                    // Actualiza la URL sin recargar para que el botón "atrás" funcione
                    window.history.pushState({}, '', url);
                })
                .catch(err => {
                    console.error('Error loading pagination:', err);
                    container.style.opacity = '1';
                    container.style.pointerEvents = 'auto';
                });
            }
        });
    </script>
</x-app-layout>