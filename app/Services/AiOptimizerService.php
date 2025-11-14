<?php

namespace App\Services;

use App\Models\AiOptimization;
use App\Models\Prompt;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class AiOptimizerService
{
    protected array $models = [
        'gpt-4o' => [
            'name' => 'GPT-4o',
            'provider' => 'openai',
            'endpoint' => 'https://api.openai.com/v1/chat/completions',
            'cost_per_1k_input' => 0.005,
            'cost_per_1k_output' => 0.015,
        ],
        'gpt-4o-mini' => [
            'name' => 'GPT-4o Mini',
            'provider' => 'openai',
            'endpoint' => 'https://api.openai.com/v1/chat/completions',
            'cost_per_1k_input' => 0.00015,
            'cost_per_1k_output' => 0.0006,
        ],
        'claude-3.5-sonnet' => [
            'name' => 'Claude 3.5 Sonnet',
            'provider' => 'anthropic',
            'endpoint' => 'https://api.anthropic.com/v1/messages',
            'cost_per_1k_input' => 0.003,
            'cost_per_1k_output' => 0.015,
        ],
        'claude-3-haiku' => [
            'name' => 'Claude 3 Haiku',
            'provider' => 'anthropic',
            'endpoint' => 'https://api.anthropic.com/v1/messages',
            'cost_per_1k_input' => 0.00025,
            'cost_per_1k_output' => 0.00125,
        ],
        'llama-3.1-70b' => [
            'name' => 'Llama 3.1 70B',
            'provider' => 'groq',
            'endpoint' => 'https://api.groq.com/openai/v1/chat/completions',
            'cost_per_1k_input' => 0.00059,
            'cost_per_1k_output' => 0.00079,
        ],
        'gemini-1.5-pro' => [
            'name' => 'Gemini 1.5 Pro',
            'provider' => 'google',
            'endpoint' => 'https://generativelanguage.googleapis.com/v1beta/models/gemini-1.5-pro:generateContent',
            'cost_per_1k_input' => 0.00125,
            'cost_per_1k_output' => 0.005,
        ],
    ];

    protected string $systemPrompt = <<<'PROMPT'
You are an expert prompt engineer. Analyze the given prompt and optimize it for:

1. **Clarity**: Make instructions crystal clear and unambiguous
2. **Specificity**: Add specific details, constraints, and examples
3. **Structure**: Organize the prompt logically with clear sections
4. **Context**: Include necessary background information
5. **Output Format**: Specify exact output format and structure

Return ONLY the optimized prompt text without any explanation or meta-commentary.
PROMPT;

    public function optimizePrompt(Prompt $prompt, string $model = 'gpt-4o-mini'): AiOptimization
    {
        $startTime = microtime(true);

        try {
            $optimizedContent = $this->callAiModel($model, $prompt->content);
            $score = $this->calculateScore($prompt->content, $optimizedContent);
            $metrics = $this->calculateMetrics($optimizedContent);
            $tokensUsed = $this->estimateTokens($prompt->content) + $this->estimateTokens($optimizedContent);
            $cost = $this->calculateCost($model, $tokensUsed);

            $responseTime = (int)((microtime(true) - $startTime) * 1000);

            return AiOptimization::create([
                'prompt_id' => $prompt->id,
                'user_id' => $prompt->user_id,
                'model' => $model,
                'original_content' => $prompt->content,
                'optimized_content' => $optimizedContent,
                'score' => $score,
                'metrics' => $metrics,
                'tokens_used' => $tokensUsed,
                'cost' => $cost,
                'response_time_ms' => $responseTime,
                'optimized_at' => now(),
            ]);
        } catch (\Exception $e) {
            Log::error('AI Optimization failed', [
                'model' => $model,
                'prompt_id' => $prompt->id,
                'error' => $e->getMessage(),
            ]);

            throw $e;
        }
    }

    public function compareModels(Prompt $prompt, array $models = null): array
    {
        $models = $models ?? array_keys($this->models);
        $results = [];

        foreach ($models as $model) {
            try {
                $results[$model] = $this->optimizePrompt($prompt, $model);
            } catch (\Exception $e) {
                $results[$model] = [
                    'error' => $e->getMessage(),
                ];
            }
        }

        return $results;
    }

    protected function callAiModel(string $model, string $prompt): string
    {
        $config = $this->models[$model] ?? throw new \Exception("Model {$model} not supported");

        return match ($config['provider']) {
            'openai', 'groq' => $this->callOpenAiCompatible($config, $prompt),
            'anthropic' => $this->callAnthropic($config, $prompt),
            'google' => $this->callGoogleAi($config, $prompt),
            default => throw new \Exception("Provider {$config['provider']} not implemented"),
        };
    }

    protected function callOpenAiCompatible(array $config, string $prompt): string
    {
        $apiKey = $config['provider'] === 'groq'
            ? config('services.groq.api_key')
            : config('services.openai.api_key');

        $response = Http::withHeaders([
            'Authorization' => "Bearer {$apiKey}",
            'Content-Type' => 'application/json',
        ])->timeout(120)->post($config['endpoint'], [
            'model' => array_key_first(array_filter($this->models, fn($m) => $m === $config)),
            'messages' => [
                ['role' => 'system', 'content' => $this->systemPrompt],
                ['role' => 'user', 'content' => $prompt],
            ],
            'temperature' => 0.7,
            'max_tokens' => 2000,
        ]);

        if (!$response->successful()) {
            throw new \Exception("API call failed: " . $response->body());
        }

        return $response->json('choices.0.message.content');
    }

    protected function callAnthropic(array $config, string $prompt): string
    {
        $apiKey = config('services.anthropic.api_key');

        $response = Http::withHeaders([
            'x-api-key' => $apiKey,
            'anthropic-version' => '2023-06-01',
            'Content-Type' => 'application/json',
        ])->timeout(120)->post($config['endpoint'], [
            'model' => array_key_first(array_filter($this->models, fn($m) => $m === $config)),
            'messages' => [
                ['role' => 'user', 'content' => $this->systemPrompt . "\n\n" . $prompt],
            ],
            'max_tokens' => 2000,
        ]);

        if (!$response->successful()) {
            throw new \Exception("API call failed: " . $response->body());
        }

        return $response->json('content.0.text');
    }

    protected function callGoogleAi(array $config, string $prompt): string
    {
        $apiKey = config('services.google_ai.api_key');

        $response = Http::timeout(120)->post($config['endpoint'] . "?key={$apiKey}", [
            'contents' => [
                ['parts' => [['text' => $this->systemPrompt . "\n\n" . $prompt]]],
            ],
            'generationConfig' => [
                'temperature' => 0.7,
                'maxOutputTokens' => 2000,
            ],
        ]);

        if (!$response->successful()) {
            throw new \Exception("API call failed: " . $response->body());
        }

        return $response->json('candidates.0.content.parts.0.text');
    }

    protected function calculateScore(string $original, string $optimized): float
    {
        $scores = [];

        // Length improvement (optimal: 1.5-2x original)
        $lengthRatio = strlen($optimized) / strlen($original);
        $scores['length'] = $lengthRatio >= 1.5 && $lengthRatio <= 3 ? 100 : 50;

        // Structure (has clear sections)
        $hasStructure = preg_match_all('/^#+\s|\d+\.|^-\s/m', $optimized) > 0;
        $scores['structure'] = $hasStructure ? 100 : 50;

        // Specificity (has examples, constraints)
        $hasExamples = stripos($optimized, 'example') !== false;
        $hasConstraints = preg_match('/must|should|required|mandatory/i', $optimized);
        $scores['specificity'] = ($hasExamples + $hasConstraints) * 50;

        // Clarity (shorter sentences, clear language)
        $avgSentenceLength = strlen($optimized) / (substr_count($optimized, '.') + 1);
        $scores['clarity'] = $avgSentenceLength < 150 ? 100 : 70;

        return round(array_sum($scores) / count($scores), 2);
    }

    protected function calculateMetrics(string $content): array
    {
        return [
            'word_count' => str_word_count($content),
            'char_count' => strlen($content),
            'sentence_count' => substr_count($content, '.') + substr_count($content, '!') + substr_count($content, '?'),
            'has_structure' => preg_match_all('/^#+\s|\d+\.|^-\s/m', $content) > 0,
            'has_examples' => stripos($content, 'example') !== false,
            'has_constraints' => preg_match('/must|should|required|mandatory/i', $content) > 0,
        ];
    }

    protected function estimateTokens(string $text): int
    {
        // Rough estimation: 1 token ≈ 4 characters
        return (int)(strlen($text) / 4);
    }

    protected function calculateCost(string $model, int $tokens): float
    {
        $config = $this->models[$model];
        $inputCost = ($tokens / 1000) * $config['cost_per_1k_input'];
        $outputCost = ($tokens / 1000) * $config['cost_per_1k_output'];

        return round($inputCost + $outputCost, 6);
    }

    public function getAvailableModels(): array
    {
        return $this->models;
    }
}
