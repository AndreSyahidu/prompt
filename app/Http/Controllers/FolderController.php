<?php

namespace App\Http\Controllers;

use App\Models\Folder;
use Illuminate\Http\Request;

class FolderController extends Controller
{
    public function index()
    {
        $folders = auth()->user()
            ->folders()
            ->with(['children', 'prompts'])
            ->rootFolders()
            ->get();

        return view('folders.index', compact('folders'));
    }

    public function create()
    {
        $folders = auth()->user()->folders()->rootFolders()->get();
        return view('folders.create', compact('folders'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string|max:500',
            'parent_id' => 'nullable|exists:folders,id',
            'color' => 'nullable|string|regex:/^#[0-9A-Fa-f]{6}$/',
            'icon' => 'nullable|string|max:50',
        ]);

        // Validate parent belongs to user
        if ($validated['parent_id']) {
            $parent = Folder::findOrFail($validated['parent_id']);
            if ($parent->user_id !== auth()->id()) {
                abort(403, 'Unauthorized');
            }
        }

        $folder = auth()->user()->folders()->create($validated);

        if ($request->expectsJson()) {
            return response()->json([
                'message' => 'Folder berhasil dibuat',
                'folder' => $folder,
            ], 201);
        }

        return redirect()->route('folders.index')->with('success', 'Folder berhasil dibuat');
    }

    public function edit(Folder $folder)
    {
        $this->authorize('update', $folder);

        $folders = auth()->user()
            ->folders()
            ->where('id', '!=', $folder->id)
            ->rootFolders()
            ->get();

        return view('folders.edit', compact('folder', 'folders'));
    }

    public function update(Request $request, Folder $folder)
    {
        $this->authorize('update', $folder);

        $validated = $request->validate([
            'name' => 'sometimes|string|max:255',
            'description' => 'nullable|string|max:500',
            'parent_id' => 'nullable|exists:folders,id',
            'color' => 'nullable|string|regex:/^#[0-9A-Fa-f]{6}$/',
            'icon' => 'nullable|string|max:50',
            'order' => 'nullable|integer',
        ]);

        // Validate parent belongs to user and prevent circular reference
        if (isset($validated['parent_id'])) {
            if ($validated['parent_id'] == $folder->id) {
                return back()->withErrors(['parent_id' => 'Folder tidak bisa menjadi parent-nya sendiri']);
            }

            $parent = Folder::findOrFail($validated['parent_id']);
            if ($parent->user_id !== auth()->id()) {
                abort(403, 'Unauthorized');
            }
        }

        $folder->update($validated);

        if ($request->expectsJson()) {
            return response()->json([
                'message' => 'Folder berhasil diperbarui',
                'folder' => $folder,
            ]);
        }

        return redirect()->route('folders.index')->with('success', 'Folder berhasil diperbarui');
    }

    public function destroy(Folder $folder)
    {
        $this->authorize('delete', $folder);

        // Move prompts to parent folder or null
        $folder->prompts()->update(['folder_id' => $folder->parent_id]);

        // Move child folders to parent or null
        $folder->children()->update(['parent_id' => $folder->parent_id]);

        $folder->delete();

        return response()->json([
            'message' => 'Folder berhasil dihapus',
        ]);
    }
}
