<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class Prompt extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'user_id',
        'folder_id',
        'title',
        'slug',
        'content',
        'description',
        'language',
        'is_public',
        'is_featured',
        'version_number',
        'views_count',
        'uses_count',
        'favorites_count',
        'avg_rating',
        'variables',
        'metadata',
        'published_at',
    ];

    protected $casts = [
        'is_public' => 'boolean',
        'is_featured' => 'boolean',
        'variables' => 'array',
        'metadata' => 'array',
        'published_at' => 'datetime',
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($prompt) {
            if (empty($prompt->slug)) {
                $prompt->slug = Str::slug($prompt->title) . '-' . Str::random(8);
            }
        });

        static::created(function ($prompt) {
            // Create initial version
            $prompt->createVersion($prompt->content, 'Initial version');
        });

        static::updated(function ($prompt) {
            if ($prompt->isDirty('content')) {
                $prompt->version_number++;
                $prompt->saveQuietly();
                $prompt->createVersion($prompt->content, 'Content updated');
            }
        });
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function folder(): BelongsTo
    {
        return $this->belongsTo(Folder::class);
    }

    public function tags(): BelongsToMany
    {
        return $this->belongsToMany(Tag::class);
    }

    public function versions(): HasMany
    {
        return $this->hasMany(PromptVersion::class)->orderByDesc('version_number');
    }

    public function optimizations(): HasMany
    {
        return $this->hasMany(AiOptimization::class)->orderByDesc('created_at');
    }

    public function analytics(): HasMany
    {
        return $this->hasMany(PromptAnalytic::class);
    }

    public function favorites(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'favorites')->withTimestamps();
    }

    public function createVersion(string $content, ?string $summary = null): PromptVersion
    {
        return $this->versions()->create([
            'user_id' => $this->user_id,
            'version_number' => $this->version_number,
            'content' => $content,
            'change_summary' => $summary,
            'commit_hash' => $this->generateCommitHash($content),
            'committed_at' => now(),
        ]);
    }

    public function recordView(?User $user = null): void
    {
        $this->increment('views_count');

        PromptAnalytic::create([
            'prompt_id' => $this->id,
            'user_id' => $user?->id,
            'event_type' => 'view',
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent(),
            'referer' => request()->header('referer'),
            'created_at' => now(),
        ]);
    }

    public function recordUse(?User $user = null, array $metadata = []): void
    {
        $this->increment('uses_count');

        PromptAnalytic::create([
            'prompt_id' => $this->id,
            'user_id' => $user?->id,
            'event_type' => 'use',
            'model_used' => $metadata['model'] ?? null,
            'tokens_used' => $metadata['tokens'] ?? 0,
            'response_time_ms' => $metadata['response_time'] ?? 0,
            'success' => $metadata['success'] ?? true,
            'error_message' => $metadata['error'] ?? null,
            'ip_address' => request()->ip(),
            'metadata' => $metadata,
            'created_at' => now(),
        ]);
    }

    public function toggleFavorite(User $user): bool
    {
        if ($this->favorites()->where('user_id', $user->id)->exists()) {
            $this->favorites()->detach($user->id);
            $this->decrement('favorites_count');
            return false;
        } else {
            $this->favorites()->attach($user->id);
            $this->increment('favorites_count');
            return true;
        }
    }

    public function isFavoritedBy(?User $user): bool
    {
        if (!$user) {
            return false;
        }

        return $this->favorites()->where('user_id', $user->id)->exists();
    }

    protected function generateCommitHash(string $content): string
    {
        return hash('sha1', $content . $this->id . now()->timestamp);
    }

    public function scopePublic($query)
    {
        return $query->where('is_public', true);
    }

    public function scopeFeatured($query)
    {
        return $query->where('is_featured', true);
    }

    public function scopeSearch($query, string $search)
    {
        return $query->where(function ($q) use ($search) {
            $q->where('title', 'like', "%{$search}%")
                ->orWhere('description', 'like', "%{$search}%")
                ->orWhere('content', 'like', "%{$search}%");
        });
    }
}
