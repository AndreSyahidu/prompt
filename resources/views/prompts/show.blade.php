<x-app-layout>
    @section('title', $prompt->title)

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <!-- Breadcrumb -->
            <nav class="text-sm text-gray-600 dark:text-gray-400 mb-6">
                <a href="{{ route('marketplace') }}" class="hover:text-blue-600">Marketplace</a>
                <span class="mx-2">/</span>
                <span class="text-gray-900 dark:text-white">{{ $prompt->title }}</span>
            </nav>

            <!-- Header -->
            <div class="card mb-6">
                <div class="flex items-start justify-between mb-4">
                    <div class="flex-1">
                        <h1 class="text-3xl font-bold text-gray-900 dark:text-white mb-2">
                            {{ $prompt->title }}
                        </h1>
                        <p class="text-gray-600 dark:text-gray-400">
                            {{ $prompt->description }}
                        </p>
                    </div>

                    @auth
                        <button
                            onclick="toggleFavorite({{ $prompt->id }})"
                            id="favoriteBtn"
                            class="ml-4 p-3 rounded-lg hover:bg-gray-100 dark:hover:bg-gray-700 transition">
                            <svg class="h-6 w-6 {{ $prompt->isFavoritedBy(auth()->user()) ? 'fill-current text-red-500' : 'text-gray-400' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z" />
                            </svg>
                        </button>
                    @endauth
                </div>

                <!-- Meta Info -->
                <div class="flex flex-wrap gap-4 text-sm text-gray-600 dark:text-gray-400 border-t border-gray-200 dark:border-gray-700 pt-4">
                    <span class="flex items-center">
                        <svg class="h-4 w-4 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                        </svg>
                        By {{ $prompt->user->name }}
                    </span>
                    <span class="flex items-center">
                        <svg class="h-4 w-4 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                        </svg>
                        {{ number_format($prompt->views_count) }} views
                    </span>
                    <span class="flex items-center">
                        <svg class="h-4 w-4 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" />
                        </svg>
                        {{ number_format($prompt->uses_count) }} uses
                    </span>
                    <span class="flex items-center">
                        <svg class="h-4 w-4 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z" />
                        </svg>
                        {{ number_format($prompt->favorites_count) }} favorites
                    </span>
                </div>

                <!-- Tags -->
                @if($prompt->tags->count() > 0)
                    <div class="flex flex-wrap gap-2 mt-4">
                        @foreach($prompt->tags as $tag)
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium"
                                  style="background-color: {{ $tag->color }}22; color: {{ $tag->color }};">
                                {{ $tag->name }}
                            </span>
                        @endforeach
                    </div>
                @endif
            </div>

            <!-- Content -->
            <div class="card mb-6">
                <h2 class="text-xl font-semibold text-gray-900 dark:text-white mb-4">Prompt Content</h2>
                <div class="bg-gray-50 dark:bg-gray-900 rounded-lg p-6">
                    <pre class="text-sm text-gray-800 dark:text-gray-200 whitespace-pre-wrap font-mono">{{ $prompt->content }}</pre>
                </div>

                <!-- Copy Button -->
                <div class="mt-4 flex gap-3">
                    <button onclick="copyPrompt()" class="btn-primary flex-1">
                        📋 Copy Prompt
                    </button>

                    @auth
                        @if($prompt->user_id !== auth()->id())
                            <form action="{{ route('prompts.fork', $prompt) }}" method="POST" class="flex-1">
                                @csrf
                                <button type="submit" class="btn-secondary w-full">
                                    🔀 Fork Prompt
                                </button>
                            </form>
                        @else
                            <a href="{{ route('playground.prompt', $prompt) }}" class="btn-secondary flex-1 text-center">
                                ✏️ Edit
                            </a>
                        @endif
                    @endauth
                </div>
            </div>

            <!-- Version History -->
            @if($prompt->versions->count() > 1)
                <div class="card">
                    <h2 class="text-xl font-semibold text-gray-900 dark:text-white mb-4">Version History</h2>
                    <div class="space-y-3">
                        @foreach($prompt->versions->take(5) as $version)
                            <div class="flex items-center justify-between p-3 bg-gray-50 dark:bg-gray-900 rounded-lg">
                                <div>
                                    <span class="font-semibold text-gray-900 dark:text-white">v{{ $version->version_number }}</span>
                                    <span class="text-sm text-gray-600 dark:text-gray-400 ml-3">
                                        {{ $version->change_summary ?? 'No summary' }}
                                    </span>
                                </div>
                                <span class="text-sm text-gray-500 dark:text-gray-400">
                                    {{ $version->committed_at->diffForHumans() }}
                                </span>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>
    </div>

    @push('scripts')
    <script>
        function copyPrompt() {
            const content = @json($prompt->content);
            navigator.clipboard.writeText(content).then(() => {
                alert('Prompt copied to clipboard!');
            });
        }

        function toggleFavorite(promptId) {
            fetch(`/prompts/${promptId}/favorite`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                }
            })
            .then(response => response.json())
            .then(data => {
                const btn = document.getElementById('favoriteBtn');
                const svg = btn.querySelector('svg');
                if (data.is_favorited) {
                    svg.classList.add('fill-current', 'text-red-500');
                    svg.classList.remove('text-gray-400');
                } else {
                    svg.classList.remove('fill-current', 'text-red-500');
                    svg.classList.add('text-gray-400');
                }
            });
        }
    </script>
    @endpush
</x-app-layout>
