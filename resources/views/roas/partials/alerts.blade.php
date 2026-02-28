{{-- Alerta de Éxito con Alpine.js (Auto-dismiss) --}}
@if (session('success'))
<div x-data="{ show: true }" 
     x-init="setTimeout(() => show = false, 5000)" 
     x-show="show"
     x-transition:leave="transition ease-in duration-500"
     x-transition:leave-start="opacity-100"
     x-transition:leave-end="opacity-0"
     class="mb-6 p-4 bg-green-100 border-l-4 border-green-500 text-green-700 dark:bg-green-900/30 dark:text-green-400 shadow-sm" role="alert">
    <div class="flex items-center">
        <span class="mr-2 text-lg">✓</span>
        <div>
            <p class="font-bold text-xs uppercase tracking-widest opacity-70">Sistema: Ingestión Exitosa</p>
            <p class="text-sm">{{ session('success') }}</p>
        </div>
    </div>
</div>
@endif

{{-- Alerta de Riesgo: Gasto > Ingreso --}}
@if($viewModel->hasDeficit())
<div class="flex p-4 mb-6 text-sm text-red-800 border border-red-300 rounded-xl bg-red-50 dark:bg-gray-800 dark:text-red-400 dark:border-red-800 shadow-sm" role="alert">
    <span class="text-xl mr-3 animate-pulse">⚠️</span>
    <div>
        <span class="font-bold text-lg block mb-1">Déficit Detectado</span>
        <p>
            Actualmente estás gastando más de lo que ingresas. 
            Gasto Total: <span class="font-mono font-bold">${{ number_format($viewModel->totalSpend(), 2) }}</span> | 
            Ingreso Total: <span class="font-mono font-bold">${{ number_format($viewModel->totalRevenue(), 2) }}</span>
        </p>
    </div>
</div>
@endif