<?php

namespace App\Http\Controllers;

use App\Models\AiOptimization;
use App\Models\Prompt;
use App\Services\AiOptimizerService;
use Illuminate\Http\Request;

class AiOptimizerController extends Controller
{
    protected AiOptimizerService $optimizer;

    public function __construct(AiOptimizerService $optimizer)
    {
        $this->optimizer = $optimizer;
    }

    public function optimize(Request $request, Prompt $prompt)
    {
        $this->authorize('view', $prompt);

        $validated = $request->validate([
            'model' => 'required|string|in:gpt-4o,gpt-4o-mini,claude-3.5-sonnet,claude-3-haiku,llama-3.1-70b,gemini-1.5-pro',
        ]);

        try {
            $optimization = $this->optimizer->optimizePrompt($prompt, $validated['model']);

            return response()->json([
                'message' => 'Optimasi berhasil',
                'optimization' => $optimization,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Optimasi gagal: ' . $e->getMessage(),
            ], 500);
        }
    }

    public function compare(Request $request, Prompt $prompt)
    {
        $this->authorize('view', $prompt);

        $validated = $request->validate([
            'models' => 'required|array|min:2|max:4',
            'models.*' => 'string|in:gpt-4o,gpt-4o-mini,claude-3.5-sonnet,claude-3-haiku,llama-3.1-70b,gemini-1.5-pro',
        ]);

        try {
            $results = $this->optimizer->compareModels($prompt, $validated['models']);

            $successful = [];
            $failed = [];

            foreach ($results as $model => $result) {
                if (is_array($result) && isset($result['error'])) {
                    $failed[$model] = $result['error'];
                } else {
                    $successful[$model] = $result;
                }
            }

            return response()->json([
                'message' => 'Perbandingan selesai',
                'successful' => $successful,
                'failed' => $failed,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Perbandingan gagal: ' . $e->getMessage(),
            ], 500);
        }
    }

    public function apply(AiOptimization $optimization)
    {
        $this->authorize('update', $optimization->prompt);

        if ($optimization->applied) {
            return response()->json([
                'message' => 'Optimasi ini sudah diterapkan sebelumnya',
            ], 400);
        }

        $optimization->apply();

        return response()->json([
            'message' => 'Optimasi berhasil diterapkan',
            'prompt' => $optimization->prompt,
        ]);
    }
}
