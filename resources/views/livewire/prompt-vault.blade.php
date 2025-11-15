<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <!-- Header -->
    <div class="flex items-center justify-between mb-6">
        <div>
            <h1 class="text-3xl font-bold text-gray-900 dark:text-white">Prompt Vault</h1>
            <p class="mt-2 text-gray-600 dark:text-gray-400">Kelola dan organisir semua prompt Anda</p>
        </div>
        <div class="flex items-center space-x-3">
            <!-- View Mode Toggle -->
            <div class="bg-gray-200 dark:bg-gray-700 rounded-lg p-1 flex">
                <button
                    wire:click="$set('viewMode', 'grid')"
                    class="px-3 py-2 rounded {{ $viewMode === 'grid' ? 'bg-white dark:bg-gray-800 shadow' : '' }}">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z" />
                    </svg>
                </button>
                <button
                    wire:click="$set('viewMode', 'list')"
                    class="px-3 py-2 rounded {{ $viewMode === 'list' ? 'bg-white dark:bg-gray-800 shadow' : '' }}">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
                </button>
            </div>

            <!-- New Prompt Button -->
            <a href="{{ route('playground') }}" class="btn-primary">
                + Prompt Baru
            </a>
        </div>
    </div>

    <!-- Search & Filters -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-6">
        <!-- Search -->
        <div class="md:col-span-2">
            <input
                type="text"
                wire:model.live.debounce.300ms="search"
                placeholder="Cari prompt..."
                class="input-field">
        </div>

        <!-- Folder Filter -->
        <div>
            <select wire:model.live="selectedFolder" class="input-field">
                <option value="">Semua Folder</option>
                @foreach($folders as $folder)
                    <option value="{{ $folder->id }}">{{ $folder->name }}</option>
                @endforeach
            </select>
        </div>

        <!-- Sort -->
        <div>
            <select wire:model.live="sortBy" class="input-field">
                <option value="updated_at">Terbaru Diupdate</option>
                <option value="created_at">Terbaru Dibuat</option>
                <option value="title">Judul A-Z</option>
                <option value="views_count">Paling Banyak Dilihat</option>
                <option value="uses_count">Paling Sering Digunakan</option>
            </select>
        </div>
    </div>

    <!-- Tags Filter -->
    @if($tags->count() > 0)
        <div class="mb-6 flex flex-wrap gap-2">
            @foreach($tags as $tag)
                <button
                    wire:click="toggleTag({{ $tag->id }})"
                    class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium transition
                        {{ in_array($tag->id, $selectedTags)
                            ? 'bg-blue-600 text-white'
                            : 'bg-gray-200 dark:bg-gray-700 text-gray-700 dark:text-gray-300 hover:bg-gray-300 dark:hover:bg-gray-600' }}">
                    {{ $tag->name }}
                    <span class="ml-2 text-xs opacity-75">({{ $tag->prompts_count }})</span>
                </button>
            @endforeach
        </div>
    @endif

    <!-- Prompts Grid/List -->
    @if($prompts->count() > 0)
        @if($viewMode === 'grid')
            <!-- Grid View -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach($prompts as $prompt)
                    <div class="card hover:shadow-lg transition duration-200">
                        <!-- Header -->
                        <div class="flex items-start justify-between mb-3">
                            <h3 class="font-semibold text-gray-900 dark:text-white line-clamp-2">
                                {{ $prompt->title }}
                            </h3>
                            <button
                                wire:click="toggleFavorite({{ $prompt->id }})"
                                class="text-gray-400 hover:text-red-500 transition">
                                <svg class="h-5 w-5 {{ $prompt->isFavoritedBy(auth()->user()) ? 'fill-current text-red-500' : '' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z" />
                                </svg>
                            </button>
                        </div>

                        <!-- Description -->
                        <p class="text-sm text-gray-600 dark:text-gray-400 line-clamp-3 mb-4">
                            {{ $prompt->description ?? Str::limit($prompt->content, 100) }}
                        </p>

                        <!-- Tags -->
                        @if($prompt->tags->count() > 0)
                            <div class="flex flex-wrap gap-1 mb-4">
                                @foreach($prompt->tags->take(3) as $tag)
                                    <span class="inline-block px-2 py-1 text-xs rounded-full" style="background-color: {{ $tag->color }}22; color: {{ $tag->color }};">
                                        {{ $tag->name }}
                                    </span>
                                @endforeach
                            </div>
                        @endif

                        <!-- Stats -->
                        <div class="flex items-center justify-between text-xs text-gray-500 dark:text-gray-400 mb-4">
                            <span>👁️ {{ $prompt->views_count }}</span>
                            <span>⚡ {{ $prompt->uses_count }}</span>
                            <span>{{ $prompt->updated_at->diffForHumans() }}</span>
                        </div>

                        <!-- Actions -->
                        <div class="flex gap-2">
                            <a href="{{ route('playground.prompt', $prompt) }}" class="btn-primary text-sm flex-1 text-center">
                                Buka
                            </a>
                            <button
                                wire:click="deletePrompt({{ $prompt->id }})"
                                wire:confirm="Yakin ingin menghapus prompt ini?"
                                class="btn-secondary text-sm">
                                🗑️
                            </button>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <!-- List View -->
            <div class="space-y-4">
                @foreach($prompts as $prompt)
                    <div class="card flex items-center justify-between hover:shadow-lg transition duration-200">
                        <div class="flex-1 min-w-0">
                            <h3 class="font-semibold text-gray-900 dark:text-white truncate">
                                {{ $prompt->title }}
                            </h3>
                            <p class="text-sm text-gray-600 dark:text-gray-400 truncate">
                                {{ $prompt->description ?? Str::limit($prompt->content, 150) }}
                            </p>
                            <div class="flex items-center gap-4 mt-2 text-xs text-gray-500 dark:text-gray-400">
                                <span>👁️ {{ $prompt->views_count }}</span>
                                <span>⚡ {{ $prompt->uses_count }}</span>
                                <span>{{ $prompt->updated_at->diffForHumans() }}</span>
                            </div>
                        </div>
                        <div class="flex items-center gap-2 ml-4">
                            <a href="{{ route('playground.prompt', $prompt) }}" class="btn-primary text-sm">
                                Buka
                            </a>
                            <button wire:click="toggleFavorite({{ $prompt->id }})" class="text-gray-400 hover:text-red-500">
                                <svg class="h-5 w-5 {{ $prompt->isFavoritedBy(auth()->user()) ? 'fill-current text-red-500' : '' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z" />
                                </svg>
                            </button>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif

        <!-- Pagination -->
        <div class="mt-8">
            {{ $prompts->links() }}
        </div>
    @else
        <!-- Empty State -->
        <div class="text-center py-12">
            <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
            </svg>
            <h3 class="mt-2 text-sm font-medium text-gray-900 dark:text-white">Belum ada prompt</h3>
            <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Mulai dengan membuat prompt pertama Anda.</p>
            <div class="mt-6">
                <a href="{{ route('playground') }}" class="btn-primary">
                    + Buat Prompt Pertama
                </a>
            </div>
        </div>
    @endif
</div>
