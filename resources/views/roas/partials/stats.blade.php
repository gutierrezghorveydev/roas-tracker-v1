<div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
    {{-- KPI: AVERAGE ROAS --}}
    <div class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow-sm border-t-4 {{ $viewModel->borderClass() }}">
        <p class="text-sm font-medium text-gray-500 dark:text-gray-400">{{ __('Average ROAS') }}</p>
        <p class="text-2xl font-bold {{ $viewModel->totalRevenue() >= $viewModel->totalSpend() ? 'text-green-600' : 'text-red-600' }}">
            {{ number_format($viewModel->averageRoas(), 2) }}x
        </p>
    </div>

    {{-- KPI: TOTAL REVENUE --}}
    <div class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow-sm border-t-4 {{ $viewModel->borderClass() }}">
        <p class="text-sm font-medium text-gray-500 dark:text-gray-400">{{ __('Total Revenue') }}</p>
        <p class="text-2xl font-bold text-green-600 dark:text-green-400">
            ${{ number_format($viewModel->totalRevenue(), 2) }}
        </p>
    </div>

    {{-- KPI: TOTAL SPEND --}}
    @php $color = $viewModel->statusColor(); @endphp
    <div class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow-sm border-t-4 
    {{ $color === 'green' ? 'border-green-500' : 'border-red-500' }}">
        <p class="text-sm font-medium text-gray-500 dark:text-gray-400">{{ __('Total Spend') }}</p>
        <p class="text-2xl font-bold text-gray-900 dark:text-white">
            ${{ number_format($viewModel->totalSpend(), 2) }}
        </p>
    </div>

    {{-- KPI: AVERAGE CPA --}}
    <div class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow-sm border-t-4 {{ $viewModel->borderClass() }}">
        <p class="text-sm font-medium text-gray-500 dark:text-gray-400">{{ __('Average CPA') }}</p>
        <p class="text-2xl font-bold text-gray-900 dark:text-white">
            ${{ number_format($viewModel->averageCpa(), 2) }}
        </p>
    </div>
</div>