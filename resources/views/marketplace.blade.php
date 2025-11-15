<x-app-layout>
    @section('title', 'Marketplace')

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Header -->
            <div class="mb-8">
                <h1 class="text-3xl font-bold text-gray-900 dark:text-white">Prompt Marketplace</h1>
                <p class="mt-2 text-gray-600 dark:text-gray-400">Temukan dan gunakan prompt terbaik dari komunitas</p>
            </div>

            <!-- Coming Soon Badge -->
            <div class="bg-gradient-to-r from-blue-600 to-purple-600 rounded-lg p-12 text-center text-white">
                <svg class="mx-auto h-16 w-16 mb-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v13m0-13V6a2 2 0 112 2h-2zm0 0V5.5A2.5 2.5 0 109.5 8H12zm-7 4h14M5 12a2 2 0 110-4h14a2 2 0 110 4M5 12v7a2 2 0 002 2h10a2 2 0 002-2v-7" />
                </svg>
                <h2 class="text-3xl font-bold mb-4">Segera Hadir!</h2>
                <p class="text-xl mb-6">Marketplace prompt akan tersedia dalam update berikutnya</p>
                <p class="text-sm opacity-90">Fitur yang akan datang:</p>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mt-6 text-left">
                    <div class="bg-white/10 rounded-lg p-4">
                        <h3 class="font-semibold mb-2">✨ Prompt Premium</h3>
                        <p class="text-sm opacity-90">Beli dan jual prompt terbaik Anda</p>
                    </div>
                    <div class="bg-white/10 rounded-lg p-4">
                        <h3 class="font-semibold mb-2">🏆 Rating & Review</h3>
                        <p class="text-sm opacity-90">Sistem rating dari pengguna</p>
                    </div>
                    <div class="bg-white/10 rounded-lg p-4">
                        <h3 class="font-semibold mb-2">💰 Monetisasi</h3>
                        <p class="text-sm opacity-90">Hasilkan uang dari prompt Anda</p>
                    </div>
                </div>
            </div>

            <!-- Preview Public Prompts -->
            <div class="mt-12">
                <h2 class="text-2xl font-bold text-gray-900 dark:text-white mb-6">Prompt Publik Terbaru</h2>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    @php
                        $publicPrompts = \App\Models\Prompt::public()
                            ->with(['user', 'tags'])
                            ->latest()
                            ->limit(6)
                            ->get();
                    @endphp

                    @forelse($publicPrompts as $prompt)
                        <div class="card">
                            <h3 class="font-semibold text-gray-900 dark:text-white mb-2">{{ $prompt->title }}</h3>
                            <p class="text-sm text-gray-600 dark:text-gray-400 mb-4 line-clamp-3">
                                {{ $prompt->description ?? Str::limit($prompt->content, 100) }}
                            </p>
                            <div class="flex items-center justify-between text-xs text-gray-500 dark:text-gray-400 mb-3">
                                <span>By {{ $prompt->user->name }}</span>
                                <span>👁️ {{ $prompt->views_count }}</span>
                            </div>
                            <a href="{{ route('prompts.show', $prompt->slug) }}" class="btn-primary text-sm w-full text-center">
                                Lihat Detail
                            </a>
                        </div>
                    @empty
                        <div class="col-span-3 text-center py-12 text-gray-500 dark:text-gray-400">
                            Belum ada prompt publik
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
