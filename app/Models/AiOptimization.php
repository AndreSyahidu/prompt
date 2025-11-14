<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AiOptimization extends Model
{
    use HasFactory;

    protected $fillable = [
        'prompt_id',
        'user_id',
        'model',
        'original_content',
        'optimized_content',
        'score',
        'metrics',
        'tokens_used',
        'cost',
        'response_time_ms',
        'feedback',
        'applied',
        'optimized_at',
    ];

    protected $casts = [
        'metrics' => 'array',
        'applied' => 'boolean',
        'optimized_at' => 'datetime',
    ];

    public function prompt(): BelongsTo
    {
        return $this->belongsTo(Prompt::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function apply(): void
    {
        $this->prompt->update([
            'content' => $this->optimized_content,
        ]);

        $this->update(['applied' => true]);
    }
}
