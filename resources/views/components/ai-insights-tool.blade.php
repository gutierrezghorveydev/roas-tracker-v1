@props(['stats'])

<style>
    @keyframes shine {
        0% {
            background-position: -200% 0;
        }

        100% {
            background-position: 200% 0;
        }
    }

    .ai-loading-gradient {
        background: linear-gradient(90deg, transparent, rgba(99, 102, 241, 0.08), transparent);
        background-size: 200% 100%;
        animation: shine 2s infinite linear;
    }

    @keyframes orbit {
        0% {
            transform: rotate(0deg) translateX(12px) rotate(0deg);
        }

        100% {
            transform: rotate(360deg) translateX(12px) rotate(-360deg);
        }
    }

    .orbit-dot {
        animation: orbit 2.5s linear infinite;
    }

    .custom-scrollbar::-webkit-scrollbar {
        width: 4px;
    }

    .custom-scrollbar::-webkit-scrollbar-track {
        background: transparent;
    }

    .custom-scrollbar::-webkit-scrollbar-thumb {
        background: rgba(99, 102, 241, 0.2);
        border-radius: 10px;
    }

    .custom-scrollbar::-webkit-scrollbar-thumb:hover {
        background: rgba(99, 102, 241, 0.5);
    }

    .focus-ring {
        box-shadow: 0 0 0 4px rgba(99, 102, 241, 0.1), 0 20px 60px rgba(0, 0, 0, 0.6);
    }
</style>

<div x-data="aiInsights('{{ route('api.ai.analyze') }}')"
    x-ref="mainContainer"
    class="mt-8 p-6 bg-slate-900 rounded-2xl border border-indigo-500/30 transition-all duration-700 relative overflow-hidden"
    :class="{ 
        'shadow-[0_0_50px_rgba(99,102,241,0.2)] border-indigo-500/60 scale-[1.01] focus-ring': loading || (insight && !completed),
        'border-emerald-500/30 shadow-[0_0_20px_rgba(16,185,129,0.1)]': completed 
    }">

    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mb-6 relative z-30">
        <div>
            <h4 class="text-white font-bold text-lg flex items-center gap-2">
                <span class="text-indigo-400" :class="loading ? 'animate-bounce' : ''">✨</span>
                {{ __('AI Strategic Consultant') }}
            </h4>
            <p class="text-indigo-400/70 text-xs font-mono">
                <span x-show="!loading && !insight">{{ __('AI Status Idle') }}</span>
                <span x-show="loading && !insight" class="animate-pulse">🤖 {{ __('AI Status Processing') }}</span>
                <span x-show="!loading && insight && !completed" class="text-indigo-300">✍️ {{ __('AI Status Writing') }}</span>
                <span x-show="completed" class="text-emerald-400">✅ {{ __('AI Status Completed') }}</span>

                <span class="ml-2 px-1.5 py-0.5 rounded border border-indigo-500/30 bg-indigo-500/10 text-[10px] text-indigo-300 uppercase tracking-tighter shadow-[0_0_8px_rgba(99,102,241,0.2)]">
                    {{ __('Engine') }}: <span x-text="driver" class="font-bold"></span>
                </span>
            </p>
        </div>

        <button type="button"
            @click="generate(@js($stats))"
            :disabled="loading"
            class="relative inline-flex items-center px-6 py-2.5 font-semibold text-sm leading-6 text-white bg-indigo-600 rounded-xl shadow-lg transition duration-300 hover:bg-indigo-500 disabled:bg-slate-800 overflow-hidden group">
            <span :class="{ 'opacity-0': loading }">🎯 {{ __('Generate Insights') }}</span>

            <template x-if="loading">
                <div class="absolute inset-0 flex items-center justify-center bg-indigo-700">
                    <svg class="animate-spin h-5 w-5 text-white" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                    </svg>
                </div>
            </template>
        </button>
    </div>

    <div x-show="insight || loading"
        x-ref="scrollContainer"
        x-transition:enter="transition ease-out duration-500"
        x-cloak
        class="relative p-5 rounded-xl border border-white/5 bg-slate-950/40 shadow-inner custom-scrollbar scroll-smooth transition-all duration-500 overflow-y-auto"
        :class="{
            'h-[500px]': loading || insight, 
            'h-auto min-h-[160px]': !loading && !insight
        }">

        <div x-show="loading && !insight"
            x-transition:leave="transition opacity duration-300"
            class="absolute inset-0 z-20 flex flex-col items-center justify-center bg-slate-900/80 backdrop-blur-sm">
            <div class="absolute inset-0 ai-loading-gradient"></div>
            <div class="relative w-12 h-12 mb-3">
                <div class="absolute inset-0 rounded-full border border-indigo-500/20 animate-ping"></div>
                <div class="absolute inset-0 flex items-center justify-center">
                    <div class="w-1.5 h-1.5 bg-indigo-400 rounded-full orbit-dot shadow-[0_0_10px_#818cf8]"></div>
                </div>
            </div>
            <p class="text-[10px] text-indigo-400/60 font-mono tracking-widest animate-pulse uppercase">{{ __('AI Status Syncing') }}</p>
        </div>

        <div class="prose prose-invert prose-indigo prose-sm max-w-none relative z-10" x-show="insight.length > 0">
            <div x-html="insight" class="whitespace-pre-wrap leading-relaxed text-indigo-50/90"></div>
            <span x-show="insight && !completed"
                class="inline-block w-1.5 h-4 bg-indigo-500 shadow-[0_0_10px_#6366f1] animate-pulse ml-1 align-middle">
            </span>
        </div>
    </div>
</div>