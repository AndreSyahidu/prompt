<?php

namespace App\Policies;

use App\Models\Prompt;
use App\Models\User;

class PromptPolicy
{
    /**
     * Determine if the user can view the prompt.
     */
    public function view(User $user, Prompt $prompt): bool
    {
        // Can view if owned by user, or if public
        return $prompt->user_id === $user->id || $prompt->is_public;
    }

    /**
     * Determine if the user can create prompts.
     */
    public function create(User $user): bool
    {
        return true;
    }

    /**
     * Determine if the user can update the prompt.
     */
    public function update(User $user, Prompt $prompt): bool
    {
        return $prompt->user_id === $user->id;
    }

    /**
     * Determine if the user can delete the prompt.
     */
    public function delete(User $user, Prompt $prompt): bool
    {
        return $prompt->user_id === $user->id || $user->isAdmin();
    }

    /**
     * Determine if the user can permanently delete the prompt.
     */
    public function forceDelete(User $user, Prompt $prompt): bool
    {
        return $user->isAdmin();
    }
}
