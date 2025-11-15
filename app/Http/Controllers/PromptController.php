<?php

namespace App\Http\Controllers;

use App\Models\Prompt;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class PromptController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'description' => 'nullable|string|max:500',
            'folder_id' => 'nullable|exists:folders,id',
            'language' => 'nullable|string|in:en,id,es,fr,de,zh,ja',
            'tags' => 'nullable|array',
            'tags.*' => 'string|max:50',
            'is_public' => 'nullable|boolean',
        ]);

        $prompt = auth()->user()->prompts()->create([
            'title' => $validated['title'],
            'content' => $validated['content'],
            'description' => $validated['description'] ?? null,
            'folder_id' => $validated['folder_id'] ?? null,
            'language' => $validated['language'] ?? 'en',
            'is_public' => $validated['is_public'] ?? false,
        ]);

        // Attach tags
        if (!empty($validated['tags'])) {
            $tagIds = [];
            foreach ($validated['tags'] as $tagName) {
                $tag = \App\Models\Tag::findOrCreateByName($tagName);
                $tagIds[] = $tag->id;
            }
            $prompt->tags()->sync($tagIds);
        }

        return response()->json([
            'message' => 'Prompt berhasil dibuat',
            'prompt' => $prompt->load('tags', 'folder'),
        ], 201);
    }

    public function update(Request $request, Prompt $prompt)
    {
        $this->authorize('update', $prompt);

        $validated = $request->validate([
            'title' => 'sometimes|string|max:255',
            'content' => 'sometimes|string',
            'description' => 'nullable|string|max:500',
            'folder_id' => 'nullable|exists:folders,id',
            'language' => 'nullable|string|in:en,id,es,fr,de,zh,ja',
            'tags' => 'nullable|array',
            'tags.*' => 'string|max:50',
            'is_public' => 'nullable|boolean',
            'is_featured' => 'nullable|boolean',
        ]);

        $prompt->update($validated);

        // Update tags if provided
        if (isset($validated['tags'])) {
            $tagIds = [];
            foreach ($validated['tags'] as $tagName) {
                $tag = \App\Models\Tag::findOrCreateByName($tagName);
                $tagIds[] = $tag->id;
            }
            $prompt->tags()->sync($tagIds);
        }

        return response()->json([
            'message' => 'Prompt berhasil diperbarui',
            'prompt' => $prompt->load('tags', 'folder'),
        ]);
    }

    public function destroy(Prompt $prompt)
    {
        $this->authorize('delete', $prompt);

        $prompt->delete();

        return response()->json([
            'message' => 'Prompt berhasil dihapus',
        ]);
    }

    public function favorite(Prompt $prompt)
    {
        $isFavorited = $prompt->toggleFavorite(auth()->user());

        return response()->json([
            'message' => $isFavorited ? 'Ditambahkan ke favorit' : 'Dihapus dari favorit',
            'is_favorited' => $isFavorited,
            'favorites_count' => $prompt->favorites_count,
        ]);
    }

    public function fork(Prompt $prompt)
    {
        // Create a copy of the prompt for the current user
        $forked = auth()->user()->prompts()->create([
            'title' => $prompt->title . ' (Fork)',
            'content' => $prompt->content,
            'description' => $prompt->description,
            'language' => $prompt->language,
            'is_public' => false,
            'metadata' => [
                'forked_from' => $prompt->id,
                'forked_at' => now()->toIso8601String(),
            ],
        ]);

        // Copy tags
        $forked->tags()->sync($prompt->tags->pluck('id'));

        return response()->json([
            'message' => 'Prompt berhasil di-fork',
            'prompt' => $forked->load('tags'),
        ], 201);
    }
}
