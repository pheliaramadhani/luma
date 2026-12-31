<?php

namespace App\Http\Controllers;

use App\Http\Requests\MaterialRequest;
use App\Models\Material;
use App\Models\Subject;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class MaterialController extends Controller
{
    /**
     * Material library milik pengguna dengan pencarian dan filter subjects.
     */
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));
        $subjectFilter = $request->integer('subject');

        $subjects = $request->user()->subjects()->orderBy('name')->get();

        $materials = Material::query()
            ->whereHas('subject', fn ($query) => $query->where('user_id', $request->user()->id))
            ->with('subject')
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($inner) use ($search) {
                    $inner->where('title', 'like', '%'.$search.'%')
                        ->orWhere('original_name', 'like', '%'.$search.'%')
                        ->orWhere('description', 'like', '%'.$search.'%');
                });
            })
            ->when($subjectFilter > 0, fn ($query) => $query->where('subject_id', $subjectFilter))
            ->latest()
            ->paginate(12)
            ->withQueryString();

        return view('materials.index', [
            'materials' => $materials,
            'subjects' => $subjects,
            'search' => $search,
            'subjectFilter' => $subjectFilter,
        ]);
    }

    public function store(MaterialRequest $request, Subject $subject): RedirectResponse
    {
        Gate::authorize('update', $subject);

        $file = $request->file('file');
        $path = $this->storeFile($file, $request->user()->id);

        $subject->materials()->create([
            'title' => $request->validated('title'),
            'description' => $request->validated('description'),
            'original_name' => $file->getClientOriginalName(),
            'file_path' => $path,
            'mime_type' => $file->getMimeType() ?? 'application/octet-stream',
            'file_size' => $file->getSize(),
        ]);

        return redirect()
            ->route('subjects.show', $subject)
            ->with('status', 'Materials uploaded successfully.');
    }

    public function update(MaterialRequest $request, Material $material): RedirectResponse
    {
        Gate::authorize('update', $material);

        $data = [
            'title' => $request->validated('title'),
            'description' => $request->validated('description'),
        ];

        $oldPath = $material->file_path;

        if ($request->hasFile('file')) {
            $file = $request->file('file');
            $path = $this->storeFile($file, $request->user()->id);

            $data += [
                'original_name' => $file->getClientOriginalName(),
                'file_path' => $path,
                'mime_type' => $file->getMimeType() ?? 'application/octet-stream',
                'file_size' => $file->getSize(),
            ];
        }

        $material->update($data);

        if (isset($path) && $oldPath !== '' && $oldPath !== $path) {
            Storage::disk('local')->delete($oldPath);
        }

        return redirect()
            ->route('subjects.show', $material->subject_id)
            ->with('status', 'Material updated successfully.');
    }

    public function download(Material $material): StreamedResponse
    {
        Gate::authorize('view', $material);

        abort_unless(Storage::disk('local')->exists($material->file_path), 404);

        return Storage::disk('local')->download($material->file_path, $material->original_name);
    }

    public function destroy(Material $material): RedirectResponse
    {
        Gate::authorize('delete', $material);

        $subjectId = $material->subject_id;
        $material->delete();

        return redirect()
            ->route('subjects.show', $subjectId)
            ->with('status', 'Material deleted successfully.');
    }

    public function show(Material $material): View
    {
        Gate::authorize('view', $material);

        $material->load('subject', 'notes.user');

        return view('materials.show', [
            'material' => $material,
            'notes' => $material->notes,
        ]);
    }

    public function view(Material $material): StreamedResponse
    {
        Gate::authorize('view', $material);

        abort_unless(Storage::disk('local')->exists($material->file_path), 404);

        return Storage::disk('local')->response($material->file_path, $material->original_name, [], 'inline');
    }

    /**
     * Save berkas ke disk privat dengan nama acak agar tidak dapat ditebak.
     */
    private function storeFile(UploadedFile $file, int $userId): string
    {
        $extension = strtolower($file->extension() ?: $file->getClientOriginalExtension());
        $filename = (string) Str::uuid().($extension !== '' ? '.'.$extension : '');

        return $file->storeAs('materials/'.$userId, $filename, 'local');
    }
}
