<?php

namespace App\Livewire;

use App\Models\Prompt;
use App\Services\AiOptimizerService;
use Livewire\Component;
use Illuminate\Support\Facades\Http;

class PromptPlayground extends Component
{
    public ?Prompt $prompt = null;
    public string $content = '';
    public string $model = 'gpt-4o-mini';
    public float $temperature = 0.7;
    public int $maxTokens = 1000;
    public string $response = '';
    public bool $loading = false;
    public array $availableModels = [];
    public string $optimizedContent = '';
    public bool $showOptimizer = false;
    public bool $optimizing = false;

    public function mount(?Prompt $prompt = null)
    {
        $this->prompt = $prompt;
        $this->content = $prompt?->content ?? '';

        $optimizerService = new AiOptimizerService();
        $this->availableModels = $optimizerService->getAvailableModels();
    }

    public function execute()
    {
        $this->validate([
            'content' => 'required|string|min:10',
            'model' => 'required|string',
            'temperature' => 'required|numeric|min:0|max:2',
            'maxTokens' => 'required|integer|min:50|max:4000',
        ]);

        $this->loading = true;
        $this->response = '';

        try {
            $startTime = microtime(true);

            $response = $this->callAiModel($this->model, $this->content);

            $responseTime = (int)((microtime(true) - $startTime) * 1000);

            $this->response = $response;

            // Record usage analytics
            if ($this->prompt) {
                $this->prompt->recordUse(auth()->user(), [
                    'model' => $this->model,
                    'tokens' => $this->estimateTokens($this->content . $response),
                    'response_time' => $responseTime,
                    'success' => true,
                ]);
            }

            $this->dispatch('prompt-executed', ['success' => true]);
        } catch (\Exception $e) {
            $this->response = "Error: " . $e->getMessage();

            if ($this->prompt) {
                $this->prompt->recordUse(auth()->user(), [
                    'model' => $this->model,
                    'success' => false,
                    'error' => $e->getMessage(),
                ]);
            }

            $this->dispatch('prompt-executed', ['success' => false, 'error' => $e->getMessage()]);
        } finally {
            $this->loading = false;
        }
    }

    public function optimize()
    {
        $this->validate([
            'content' => 'required|string|min:10',
        ]);

        $this->optimizing = true;

        try {
            $optimizer = new AiOptimizerService();

            if (!$this->prompt) {
                // Create temporary prompt for optimization
                $this->prompt = new Prompt([
                    'content' => $this->content,
                    'user_id' => auth()->id(),
                ]);
            }

            $optimization = $optimizer->optimizePrompt($this->prompt, 'gpt-4o-mini');

            $this->optimizedContent = $optimization->optimized_content;
            $this->showOptimizer = true;

            $this->dispatch('prompt-optimized', [
                'score' => $optimization->score,
                'metrics' => $optimization->metrics,
            ]);
        } catch (\Exception $e) {
            $this->dispatch('optimization-failed', ['error' => $e->getMessage()]);
        } finally {
            $this->optimizing = false;
        }
    }

    public function applyOptimization()
    {
        $this->content = $this->optimizedContent;
        $this->showOptimizer = false;

        $this->dispatch('optimization-applied');
    }

    public function copyToClipboard()
    {
        $this->dispatch('copy-to-clipboard', ['content' => $this->response]);
    }

    public function savePrompt()
    {
        $this->validate([
            'content' => 'required|string|min:10',
        ]);

        if ($this->prompt && $this->prompt->exists) {
            $this->prompt->update(['content' => $this->content]);
            $this->dispatch('prompt-saved', ['message' => 'Prompt berhasil diperbarui']);
        } else {
            $this->dispatch('show-save-modal');
        }
    }

    protected function callAiModel(string $model, string $content): string
    {
        $modelConfig = $this->availableModels[$model] ?? throw new \Exception("Model tidak didukung");

        return match ($modelConfig['provider']) {
            'openai' => $this->callOpenAi($model, $content),
            'anthropic' => $this->callAnthropic($model, $content),
            'groq' => $this->callGroq($model, $content),
            'google' => $this->callGoogleAi($model, $content),
            default => throw new \Exception("Provider tidak didukung"),
        };
    }

    protected function callOpenAi(string $model, string $content): string
    {
        $response = Http::withHeaders([
            'Authorization' => 'Bearer ' . config('services.openai.api_key'),
            'Content-Type' => 'application/json',
        ])->timeout(120)->post('https://api.openai.com/v1/chat/completions', [
            'model' => $model,
            'messages' => [
                ['role' => 'user', 'content' => $content],
            ],
            'temperature' => $this->temperature,
            'max_tokens' => $this->maxTokens,
        ]);

        if (!$response->successful()) {
            throw new \Exception("OpenAI API error: " . $response->body());
        }

        return $response->json('choices.0.message.content');
    }

    protected function callAnthropic(string $model, string $content): string
    {
        $response = Http::withHeaders([
            'x-api-key' => config('services.anthropic.api_key'),
            'anthropic-version' => '2023-06-01',
            'Content-Type' => 'application/json',
        ])->timeout(120)->post('https://api.anthropic.com/v1/messages', [
            'model' => $model,
            'messages' => [
                ['role' => 'user', 'content' => $content],
            ],
            'max_tokens' => $this->maxTokens,
        ]);

        if (!$response->successful()) {
            throw new \Exception("Anthropic API error: " . $response->body());
        }

        return $response->json('content.0.text');
    }

    protected function callGroq(string $model, string $content): string
    {
        $response = Http::withHeaders([
            'Authorization' => 'Bearer ' . config('services.groq.api_key'),
            'Content-Type' => 'application/json',
        ])->timeout(120)->post('https://api.groq.com/openai/v1/chat/completions', [
            'model' => $model,
            'messages' => [
                ['role' => 'user', 'content' => $content],
            ],
            'temperature' => $this->temperature,
            'max_tokens' => $this->maxTokens,
        ]);

        if (!$response->successful()) {
            throw new \Exception("Groq API error: " . $response->body());
        }

        return $response->json('choices.0.message.content');
    }

    protected function callGoogleAi(string $model, string $content): string
    {
        $apiKey = config('services.google_ai.api_key');

        $response = Http::timeout(120)->post(
            "https://generativelanguage.googleapis.com/v1beta/models/{$model}:generateContent?key={$apiKey}",
            [
                'contents' => [
                    ['parts' => [['text' => $content]]],
                ],
                'generationConfig' => [
                    'temperature' => $this->temperature,
                    'maxOutputTokens' => $this->maxTokens,
                ],
            ]
        );

        if (!$response->successful()) {
            throw new \Exception("Google AI API error: " . $response->body());
        }

        return $response->json('candidates.0.content.parts.0.text');
    }

    protected function estimateTokens(string $text): int
    {
        return (int)(strlen($text) / 4);
    }

    public function render()
    {
        return view('livewire.prompt-playground');
    }
}
