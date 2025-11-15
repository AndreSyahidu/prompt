<x-app-layout>
    @section('title', 'Analytics')

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Header -->
            <div class="flex items-center justify-between mb-8">
                <div>
                    <h1 class="text-3xl font-bold text-gray-900 dark:text-white">Analytics Dashboard</h1>
                    <p class="mt-2 text-gray-600 dark:text-gray-400">Track performa prompt Anda</p>
                </div>

                <!-- Period Selector -->
                <div class="flex items-center gap-2">
                    <select onchange="window.location.href='?period='+this.value" class="input-field">
                        <option value="7days" {{ $period === '7days' ? 'selected' : '' }}>7 Hari Terakhir</option>
                        <option value="30days" {{ $period === '30days' ? 'selected' : '' }}>30 Hari Terakhir</option>
                        <option value="90days" {{ $period === '90days' ? 'selected' : '' }}>90 Hari Terakhir</option>
                        <option value="all" {{ $period === 'all' ? 'selected' : '' }}>Semua</option>
                    </select>
                    <a href="{{ route('analytics.export', ['period' => $period]) }}" class="btn-secondary">
                        📥 Export CSV
                    </a>
                </div>
            </div>

            <!-- Summary Cards -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
                <div class="card">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm font-medium text-gray-600 dark:text-gray-400">Total Tokens</p>
                            <p class="mt-2 text-3xl font-bold text-gray-900 dark:text-white">
                                {{ number_format($stats['summary']['total_tokens']) }}
                            </p>
                        </div>
                        <div class="bg-blue-100 dark:bg-blue-900 p-3 rounded-full">
                            <svg class="h-8 w-8 text-blue-600 dark:text-blue-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                            </svg>
                        </div>
                    </div>
                </div>

                <div class="card">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm font-medium text-gray-600 dark:text-gray-400">Avg Response Time</p>
                            <p class="mt-2 text-3xl font-bold text-gray-900 dark:text-white">
                                {{ number_format($stats['summary']['avg_response_time']) }}ms
                            </p>
                        </div>
                        <div class="bg-green-100 dark:bg-green-900 p-3 rounded-full">
                            <svg class="h-8 w-8 text-green-600 dark:text-green-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" />
                            </svg>
                        </div>
                    </div>
                </div>

                <div class="card">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm font-medium text-gray-600 dark:text-gray-400">Success Rate</p>
                            <p class="mt-2 text-3xl font-bold text-gray-900 dark:text-white">
                                {{ number_format($stats['summary']['success_rate'], 1) }}%
                            </p>
                        </div>
                        <div class="bg-purple-100 dark:bg-purple-900 p-3 rounded-full">
                            <svg class="h-8 w-8 text-purple-600 dark:text-purple-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Charts -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
                <!-- Daily Activity Chart -->
                <div class="card">
                    <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">Aktivitas Harian</h3>
                    <canvas id="dailyActivityChart"></canvas>
                </div>

                <!-- Model Usage Chart -->
                <div class="card">
                    <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">Penggunaan Model AI</h3>
                    <canvas id="modelUsageChart"></canvas>
                </div>
            </div>

            <!-- Event Counts -->
            <div class="card mb-8">
                <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">Event Summary</h3>
                <div class="grid grid-cols-2 md:grid-cols-5 gap-4">
                    @foreach($stats['event_counts'] as $event => $count)
                        <div class="text-center">
                            <p class="text-2xl font-bold text-gray-900 dark:text-white">{{ number_format($count) }}</p>
                            <p class="text-sm text-gray-600 dark:text-gray-400 capitalize">{{ str_replace('_', ' ', $event) }}</p>
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- Top Prompts -->
            <div class="card">
                <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">Top 10 Prompt</h3>
                <div class="space-y-3">
                    @foreach($stats['top_prompts'] as $index => $item)
                        <div class="flex items-center justify-between p-3 bg-gray-50 dark:bg-gray-900 rounded-lg">
                            <div class="flex items-center">
                                <span class="flex items-center justify-center w-8 h-8 bg-blue-600 text-white rounded-full font-bold text-sm mr-3">
                                    {{ $index + 1 }}
                                </span>
                                <span class="text-gray-900 dark:text-white">{{ $item['prompt'] }}</span>
                            </div>
                            <span class="text-gray-600 dark:text-gray-400 font-semibold">{{ number_format($item['count']) }} uses</span>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
    <script>
        // Daily Activity Chart
        const dailyCtx = document.getElementById('dailyActivityChart').getContext('2d');
        new Chart(dailyCtx, {
            type: 'line',
            data: {
                labels: @json($stats['daily_activity']->pluck('date')),
                datasets: [{
                    label: 'Activity',
                    data: @json($stats['daily_activity']->pluck('count')),
                    borderColor: 'rgb(59, 130, 246)',
                    backgroundColor: 'rgba(59, 130, 246, 0.1)',
                    tension: 0.4
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: false
                    }
                }
            }
        });

        // Model Usage Chart
        const modelCtx = document.getElementById('modelUsageChart').getContext('2d');
        new Chart(modelCtx, {
            type: 'doughnut',
            data: {
                labels: @json($stats['model_usage']->pluck('model')),
                datasets: [{
                    data: @json($stats['model_usage']->pluck('count')),
                    backgroundColor: [
                        'rgb(59, 130, 246)',
                        'rgb(16, 185, 129)',
                        'rgb(245, 158, 11)',
                        'rgb(239, 68, 68)',
                        'rgb(139, 92, 246)',
                        'rgb(236, 72, 153)'
                    ]
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false
            }
        });
    </script>
    @endpush
</x-app-layout>
