<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="mb-6">
        <h1 class="text-3xl font-bold text-gray-900 dark:text-white">Prompt Playground</h1>
        <p class="mt-2 text-gray-600 dark:text-gray-400">Test dan optimalkan prompt Anda dengan berbagai model AI</p>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Input Panel -->
        <div class="space-y-4">
            <div class="card">
                <div class="flex items-center justify-between mb-4">
                    <h2 class="text-lg font-semibold text-gray-900 dark:text-white">Input</h2>
                    <button wire:click="optimize" :disabled="optimizing" class="btn-secondary text-sm">
                        <span wire:loading.remove wire:target="optimize">✨ Optimize</span>
                        <span wire:loading wire:target="optimize">Optimizing...</span>
                    </button>
                </div>

                <textarea
                    wire:model="content"
                    rows="12"
                    class="input-field font-mono text-sm"
                    placeholder="Masukkan prompt Anda di sini..."></textarea>

                <div class="mt-4 grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Model</label>
                        <select wire:model="model" class="input-field">
                            @foreach($availableModels as $key => $modelInfo)
                                <option value="{{ $key }}">{{ $modelInfo['name'] }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                            Temperature: {{ $temperature }}
                        </label>
                        <input type="range" wire:model="temperature" min="0" max="2" step="0.1" class="w-full">
                    </div>
                </div>

                <div class="mt-4">
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                        Max Tokens: {{ $maxTokens }}
                    </label>
                    <input type="range" wire:model="maxTokens" min="50" max="4000" step="50" class="w-full">
                </div>

                <div class="mt-6 flex gap-3">
                    <button
                        wire:click="execute"
                        :disabled="loading"
                        class="btn-primary flex-1">
                        <span wire:loading.remove wire:target="execute">🚀 Execute</span>
                        <span wire:loading wire:target="execute">
                            <span class="loader inline-block mr-2"></span>
                            Executing...
                        </span>
                    </button>

                    @if($prompt && $prompt->exists)
                        <button wire:click="savePrompt" class="btn-secondary">
                            💾 Save
                        </button>
                    @endif
                </div>
            </div>

            <!-- Optimizer Panel -->
            @if($showOptimizer)
                <div class="card border-2 border-blue-500">
                    <div class="flex items-center justify-between mb-4">
                        <h3 class="text-lg font-semibold text-blue-600 dark:text-blue-400">✨ Optimized Version</h3>
                        <button wire:click="$set('showOptimizer', false)" class="text-gray-400 hover:text-gray-600">
                            ✕
                        </button>
                    </div>

                    <div class="bg-blue-50 dark:bg-blue-900/20 rounded-lg p-4 mb-4">
                        <pre class="text-sm text-gray-800 dark:text-gray-200 whitespace-pre-wrap">{{ $optimizedContent }}</pre>
                    </div>

                    <button wire:click="applyOptimization" class="btn-primary w-full">
                        ✓ Apply Optimization
                    </button>
                </div>
            @endif
        </div>

        <!-- Output Panel -->
        <div class="space-y-4">
            <div class="card">
                <div class="flex items-center justify-between mb-4">
                    <h2 class="text-lg font-semibold text-gray-900 dark:text-white">Output</h2>
                    @if($response)
                        <button wire:click="copyToClipboard" class="text-sm text-blue-600 hover:text-blue-700">
                            📋 Copy
                        </button>
                    @endif
                </div>

                <div class="bg-gray-50 dark:bg-gray-900 rounded-lg p-4 min-h-[400px]">
                    @if($loading)
                        <div class="flex items-center justify-center h-full">
                            <div class="text-center">
                                <div class="loader mx-auto mb-4"></div>
                                <p class="text-gray-600 dark:text-gray-400">Generating response...</p>
                            </div>
                        </div>
                    @elseif($response)
                        <div class="prose dark:prose-invert max-w-none">
                            <pre class="text-sm text-gray-800 dark:text-gray-200 whitespace-pre-wrap">{{ $response }}</pre>
                        </div>
                    @else
                        <div class="flex items-center justify-center h-full text-gray-400">
                            <p>Output akan muncul di sini...</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    @script
    <script>
        $wire.on('copy-to-clipboard', (event) => {
            navigator.clipboard.writeText(event.content);
            alert('Copied to clipboard!');
        });

        $wire.on('prompt-executed', (event) => {
            if (event.success) {
                console.log('Prompt executed successfully');
            }
        });

        $wire.on('prompt-optimized', (event) => {
            console.log('Optimization score:', event.score);
        });
    </script>
    @endscript
</div>
