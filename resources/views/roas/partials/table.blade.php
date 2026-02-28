<div class="bg-white dark:bg-gray-800 shadow-sm sm:rounded-xl overflow-hidden border border-gray-100 dark:border-gray-700">
    <div class="overflow-x-auto">
        <table class="w-full text-sm text-left text-gray-500 dark:text-gray-400">
            <thead class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400">
                <tr>
                    <th class="px-6 py-4">{{ __('Campaign') }}</th>
                    <th class="px-6 py-4 text-right">{{ __('Spend') }}</th>
                    <th class="px-6 py-4 text-right">{{ __('Revenue') }}</th>
                    <th class="px-6 py-4 text-center">{{ __('ROAS') }}</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100 dark:divide-gray-700">
                @foreach($viewModel->transactions() as $transaction)
                <tr class="hover:bg-gray-50 dark:hover:bg-gray-900/50 transition">
                    <td class="px-6 py-4 font-medium text-gray-900 dark:text-white">{{ $transaction->campaign_name }}</td>
                    <td class="px-6 py-4 text-right">${{ number_format($transaction->spend, 2) }}</td>
                    <td class="px-6 py-4 whitespace-nowrap text-right">
                        @php
                        $isProfitable = $transaction->revenue >= $transaction->spend;
                        $hasRevenue = $transaction->revenue > 0;

                        $badgeClasses = !$hasRevenue
                        ? 'bg-gray-100 text-gray-800'
                        : ($isProfitable ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800');
                        @endphp

                        <span class="px-3 py-1 rounded-full text-xs font-bold {{ $badgeClasses }}">
                            ${{ number_format($transaction->revenue, 2) }}
                        </span>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap font-mono text-center">
                        <span class="{{ $transaction->roas >= 1 ? 'text-green-600' : 'text-red-600' }}">
                            {{ number_format($transaction->roas, 2) }}x
                        </span>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>    
</div>