<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PromptAnalytic extends Model
{
    use HasFactory;

    public $timestamps = false;

    protected $fillable = [
        'prompt_id',
        'user_id',
        'event_type',
        'model_used',
        'tokens_used',
        'response_time_ms',
        'success',
        'error_message',
        'ip_address',
        'user_agent',
        'referer',
        'metadata',
        'created_at',
    ];

    protected $casts = [
        'success' => 'boolean',
        'metadata' => 'array',
        'created_at' => 'datetime',
    ];

    public function prompt(): BelongsTo
    {
        return $this->belongsTo(Prompt::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
