<?php

namespace App\Http\Controllers;

use App\Models\PromptAnalytic;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AnalyticsController extends Controller
{
    public function index(Request $request)
    {
        $period = $request->input('period', '7days'); // 7days, 30days, 90days, all

        $dateFrom = match($period) {
            '7days' => now()->subDays(7),
            '30days' => now()->subDays(30),
            '90days' => now()->subDays(90),
            default => null,
        };

        // Get user's prompts
        $promptIds = auth()->user()->prompts()->pluck('id');

        // Build query
        $query = PromptAnalytic::whereIn('prompt_id', $promptIds);

        if ($dateFrom) {
            $query->where('created_at', '>=', $dateFrom);
        }

        // Event counts
        $eventCounts = (clone $query)
            ->select('event_type', DB::raw('count(*) as count'))
            ->groupBy('event_type')
            ->pluck('count', 'event_type');

        // Daily activity
        $dailyActivity = (clone $query)
            ->select(
                DB::raw('DATE(created_at) as date'),
                DB::raw('count(*) as count')
            )
            ->groupBy('date')
            ->orderBy('date')
            ->get();

        // Top prompts
        $topPrompts = (clone $query)
            ->select('prompt_id', DB::raw('count(*) as count'))
            ->groupBy('prompt_id')
            ->orderByDesc('count')
            ->limit(10)
            ->with('prompt:id,title')
            ->get();

        // Model usage
        $modelUsage = (clone $query)
            ->whereNotNull('model_used')
            ->select('model_used', DB::raw('count(*) as count'))
            ->groupBy('model_used')
            ->orderByDesc('count')
            ->get();

        // Cost analysis
        $totalTokens = (clone $query)->sum('tokens_used');
        $avgResponseTime = (clone $query)->avg('response_time_ms');
        $successRate = (clone $query)->where('success', true)->count() / max((clone $query)->count(), 1) * 100;

        // Format for charts
        $stats = [
            'event_counts' => $eventCounts,
            'daily_activity' => $dailyActivity->map(function ($item) {
                return [
                    'date' => $item->date,
                    'count' => $item->count,
                ];
            }),
            'top_prompts' => $topPrompts->map(function ($item) {
                return [
                    'prompt' => $item->prompt?->title ?? 'Unknown',
                    'count' => $item->count,
                ];
            }),
            'model_usage' => $modelUsage->map(function ($item) {
                return [
                    'model' => $item->model_used,
                    'count' => $item->count,
                ];
            }),
            'summary' => [
                'total_tokens' => $totalTokens,
                'avg_response_time' => round($avgResponseTime, 2),
                'success_rate' => round($successRate, 2),
            ],
        ];

        return view('analytics.index', compact('stats', 'period'));
    }

    public function export(Request $request)
    {
        $format = $request->input('format', 'csv'); // csv, json
        $period = $request->input('period', '30days');

        $dateFrom = match($period) {
            '7days' => now()->subDays(7),
            '30days' => now()->subDays(30),
            '90days' => now()->subDays(90),
            default => null,
        };

        $promptIds = auth()->user()->prompts()->pluck('id');

        $query = PromptAnalytic::with('prompt:id,title')
            ->whereIn('prompt_id', $promptIds);

        if ($dateFrom) {
            $query->where('created_at', '>=', $dateFrom);
        }

        $analytics = $query->orderByDesc('created_at')->get();

        if ($format === 'json') {
            return response()->json($analytics);
        }

        // CSV Export
        $filename = 'analytics-' . now()->format('Y-m-d') . '.csv';

        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
        ];

        $callback = function () use ($analytics) {
            $file = fopen('php://output', 'w');

            // Headers
            fputcsv($file, ['Date', 'Prompt', 'Event Type', 'Model', 'Tokens', 'Response Time (ms)', 'Success']);

            // Data
            foreach ($analytics as $row) {
                fputcsv($file, [
                    $row->created_at->format('Y-m-d H:i:s'),
                    $row->prompt?->title ?? 'N/A',
                    $row->event_type,
                    $row->model_used ?? 'N/A',
                    $row->tokens_used,
                    $row->response_time_ms,
                    $row->success ? 'Yes' : 'No',
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}
