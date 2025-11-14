<x-app-layout>
    @section('title', 'Dashboard')

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Welcome Header -->
            <div class="mb-8">
                <h1 class="text-3xl font-bold text-gray-900 dark:text-white">Welcome back, {{ auth()->user()->name }}! 👋</h1>
                <p class="mt-2 text-gray-600 dark:text-gray-400">Here's what's happening with your prompts today.</p>
            </div>

            <!-- Stats Grid -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
                <!-- Total Prompts -->
                <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-6">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm font-medium text-gray-600 dark:text-gray-400">Total Prompts</p>
                            <p class="mt-2 text-3xl font-bold text-gray-900 dark:text-white">
                                {{ auth()->user()->prompts()->count() }}
                            </p>
                        </div>
                        <div class="bg-blue-100 dark:bg-blue-900 p-3 rounded-full">
                            <svg class="h-8 w-8 text-blue-600 dark:text-blue-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                            </svg>
                        </div>
                    </div>
                    <div class="mt-4">
                        <a href="{{ route('vault') }}" class="text-sm text-blue-600 dark:text-blue-400 hover:underline">View all →</a>
                    </div>
                </div>

                <!-- Folders -->
                <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-6">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm font-medium text-gray-600 dark:text-gray-400">Folders</p>
                            <p class="mt-2 text-3xl font-bold text-gray-900 dark:text-white">
                                {{ auth()->user()->folders()->count() }}
                            </p>
                        </div>
                        <div class="bg-purple-100 dark:bg-purple-900 p-3 rounded-full">
                            <svg class="h-8 w-8 text-purple-600 dark:text-purple-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-6l-2-2H5a2 2 0 00-2 2z" />
                            </svg>
                        </div>
                    </div>
                    <div class="mt-4">
                        <a href="{{ route('folders.index') }}" class="text-sm text-purple-600 dark:text-purple-400 hover:underline">Manage →</a>
                    </div>
                </div>

                <!-- Total Uses -->
                <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-6">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm font-medium text-gray-600 dark:text-gray-400">Total Uses</p>
                            <p class="mt-2 text-3xl font-bold text-gray-900 dark:text-white">
                                {{ auth()->user()->prompts()->sum('uses_count') }}
                            </p>
                        </div>
                        <div class="bg-green-100 dark:bg-green-900 p-3 rounded-full">
                            <svg class="h-8 w-8 text-green-600 dark:text-green-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" />
                            </svg>
                        </div>
                    </div>
                    <div class="mt-4">
                        <span class="text-sm text-green-600 dark:text-green-400">↑ 12% this week</span>
                    </div>
                </div>

                <!-- Favorites -->
                <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-6">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm font-medium text-gray-600 dark:text-gray-400">Favorites</p>
                            <p class="mt-2 text-3xl font-bold text-gray-900 dark:text-white">
                                {{ auth()->user()->prompts()->sum('favorites_count') }}
                            </p>
                        </div>
                        <div class="bg-pink-100 dark:bg-pink-900 p-3 rounded-full">
                            <svg class="h-8 w-8 text-pink-600 dark:text-pink-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z" />
                            </svg>
                        </div>
                    </div>
                    <div class="mt-4">
                        <span class="text-sm text-gray-500 dark:text-gray-400">Total favorites</span>
                    </div>
                </div>
            </div>

            <!-- Quick Actions -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
                <!-- Create New Prompt -->
                <div class="bg-gradient-to-r from-blue-600 to-purple-600 rounded-lg shadow-lg p-8 text-white">
                    <h3 class="text-2xl font-bold mb-4">Create New Prompt</h3>
                    <p class="mb-6 opacity-90">Start building your next amazing AI prompt</p>
                    <a href="{{ route('playground') }}" class="bg-white text-blue-600 hover:bg-gray-100 px-6 py-3 rounded-lg font-semibold inline-block">
                        Open Playground →
                    </a>
                </div>

                <!-- Optimize Existing -->
                <div class="bg-gradient-to-r from-green-600 to-teal-600 rounded-lg shadow-lg p-8 text-white">
                    <h3 class="text-2xl font-bold mb-4">Optimize Prompts</h3>
                    <p class="mb-6 opacity-90">Use AI to improve your existing prompts</p>
                    <a href="{{ route('vault') }}" class="bg-white text-green-600 hover:bg-gray-100 px-6 py-3 rounded-lg font-semibold inline-block">
                        Browse Vault →
                    </a>
                </div>
            </div>

            <!-- Recent Prompts -->
            <div class="bg-white dark:bg-gray-800 rounded-lg shadow">
                <div class="px-6 py-4 border-b border-gray-200 dark:border-gray-700">
                    <h2 class="text-xl font-semibold text-gray-900 dark:text-white">Recent Prompts</h2>
                </div>
                <div class="p-6">
                    @php
                        $recentPrompts = auth()->user()->prompts()
                            ->latest()
                            ->limit(5)
                            ->get();
                    @endphp

                    @if($recentPrompts->count() > 0)
                        <div class="space-y-4">
                            @foreach($recentPrompts as $prompt)
                                <div class="flex items-center justify-between p-4 bg-gray-50 dark:bg-gray-900 rounded-lg hover:bg-gray-100 dark:hover:bg-gray-850 transition">
                                    <div class="flex-1">
                                        <h4 class="font-semibold text-gray-900 dark:text-white">{{ $prompt->title }}</h4>
                                        <p class="text-sm text-gray-600 dark:text-gray-400 mt-1">
                                            {{ Str::limit($prompt->description ?? $prompt->content, 100) }}
                                        </p>
                                        <div class="flex items-center space-x-4 mt-2 text-xs text-gray-500 dark:text-gray-400">
                                            <span>👁️ {{ $prompt->views_count }} views</span>
                                            <span>⚡ {{ $prompt->uses_count }} uses</span>
                                            <span>⏱️ {{ $prompt->updated_at->diffForHumans() }}</span>
                                        </div>
                                    </div>
                                    <div class="ml-4 flex space-x-2">
                                        <a href="{{ route('playground.prompt', $prompt) }}" class="btn-secondary text-sm">
                                            Open
                                        </a>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="text-center py-12">
                            <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                            </svg>
                            <h3 class="mt-2 text-sm font-medium text-gray-900 dark:text-white">No prompts yet</h3>
                            <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Get started by creating your first prompt.</p>
                            <div class="mt-6">
                                <a href="{{ route('playground') }}" class="btn-primary">
                                    Create First Prompt
                                </a>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
