<?php

namespace App\Http\Controllers;

use App\Http\Requests\NoteRequest;
use App\Models\Material;
use App\Models\Note;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Gate;

class NoteController extends Controller
{
    public function store(NoteRequest $request, Material $material): RedirectResponse
    {
        Gate::authorize('view', $material);

        $material->notes()->create([
            'user_id' => $request->user()->id,
            'title' => $request->validated('title'),
            'body' => $request->validated('body'),
        ]);

        return redirect()
            ->route('materials.show', $material)
            ->with('status', 'Note added successfully.');
    }

    public function update(NoteRequest $request, Note $note): RedirectResponse
    {
        Gate::authorize('view', $note->material);

        $note->update($request->validated());

        return redirect()
            ->route('materials.show', $note->material)
            ->with('status', 'Note updated successfully.');
    }

    public function destroy(Note $note): RedirectResponse
    {
        Gate::authorize('view', $note->material);

        $material = $note->material;
        $note->delete();

        return redirect()
            ->route('materials.show', $material)
            ->with('status', 'Note deleted successfully.');
    }
}
