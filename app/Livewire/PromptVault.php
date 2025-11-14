<?php

namespace App\Livewire;

use App\Models\Prompt;
use App\Models\Folder;
use App\Models\Tag;
use Livewire\Component;
use Livewire\WithPagination;

class PromptVault extends Component
{
    use WithPagination;

    public $search = '';
    public $selectedFolder = null;
    public $selectedTags = [];
    public $sortBy = 'updated_at';
    public $sortDirection = 'desc';
    public $viewMode = 'grid'; // grid or list

    public function mount()
    {
        //
    }

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function selectFolder($folderId)
    {
        $this->selectedFolder = $folderId;
        $this->resetPage();
    }

    public function toggleTag($tagId)
    {
        if (in_array($tagId, $this->selectedTags)) {
            $this->selectedTags = array_diff($this->selectedTags, [$tagId]);
        } else {
            $this->selectedTags[] = $tagId;
        }
        $this->resetPage();
    }

    public function sortBy($field)
    {
        if ($this->sortBy === $field) {
            $this->sortDirection = $this->sortDirection === 'asc' ? 'desc' : 'asc';
        } else {
            $this->sortBy = $field;
            $this->sortDirection = 'desc';
        }
    }

    public function toggleFavorite($promptId)
    {
        $prompt = Prompt::findOrFail($promptId);
        $prompt->toggleFavorite(auth()->user());

        $this->dispatch('favorite-toggled');
    }

    public function deletePrompt($promptId)
    {
        $prompt = Prompt::findOrFail($promptId);

        if ($prompt->user_id !== auth()->id()) {
            $this->dispatch('error', ['message' => 'Unauthorized']);
            return;
        }

        $prompt->delete();
        $this->dispatch('prompt-deleted');
    }

    public function render()
    {
        $query = Prompt::query()
            ->where('user_id', auth()->id())
            ->with(['folder', 'tags']);

        if ($this->search) {
            $query->search($this->search);
        }

        if ($this->selectedFolder) {
            $query->where('folder_id', $this->selectedFolder);
        }

        if (!empty($this->selectedTags)) {
            $query->whereHas('tags', function ($q) {
                $q->whereIn('tags.id', $this->selectedTags);
            });
        }

        $query->orderBy($this->sortBy, $this->sortDirection);

        $prompts = $query->paginate(12);

        $folders = Folder::where('user_id', auth()->id())
            ->rootFolders()
            ->with('children')
            ->get();

        $tags = Tag::withCount('prompts')
            ->having('prompts_count', '>', 0)
            ->orderBy('usage_count', 'desc')
            ->limit(20)
            ->get();

        return view('livewire.prompt-vault', [
            'prompts' => $prompts,
            'folders' => $folders,
            'tags' => $tags,
        ]);
    }
}
