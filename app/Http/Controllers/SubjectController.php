<?php

namespace App\Http\Controllers;

use App\Enums\AssignmentStatus;
use App\Enums\TopicStatus;
use App\Http\Requests\SubjectRequest;
use App\Models\Subject;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class SubjectController extends Controller
{
    /**
     * Register subjects milik pengguna dengan progres topics.
     */
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));

        $subjects = $request->user()
            ->subjects()
            ->withCount([
                'topics',
                'topics as completed_topics_count' => fn ($query) => $query->where('status', TopicStatus::Completed),
            ])
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($inner) use ($search) {
                    $inner->where('name', 'like', '%'.$search.'%')
                        ->orWhere('code', 'like', '%'.$search.'%')
                        ->orWhere('description', 'like', '%'.$search.'%');
                });
            })
            ->orderBy('name')
            ->paginate(12)
            ->withQueryString();

        return view('subjects.index', [
            'subjects' => $subjects,
            'search' => $search,
        ]);
    }

    public function create(): View
    {
        return view('subjects.create');
    }

    public function store(SubjectRequest $request): RedirectResponse
    {
        $subject = $request->user()->subjects()->create($request->validated());

        return redirect()
            ->route('subjects.show', $subject)
            ->with('status', 'Subject added successfully.');
    }

    public function show(Request $request, Subject $subject): View
    {
        Gate::authorize('view', $subject);

        $topics = $subject->topics()
            ->orderByRaw("CASE status WHEN 'in_progress' THEN 0 WHEN 'not_started' THEN 1 ELSE 2 END")
            ->orderBy('title')
            ->get();

        $subject->setRelation('topics', $topics);
        $subject->loadCount([
            'topics',
            'topics as completed_topics_count' => fn ($query) => $query->where('status', TopicStatus::Completed),
        ]);

        $materials = $subject->materials()
            ->latest()
            ->get();

        $assignments = $subject->assignments()
            ->orderBy('deadline')
            ->orderBy('title')
            ->get();

        return view('subjects.show', [
            'subject' => $subject,
            'topics' => $topics,
            'materials' => $materials,
            'assignments' => $assignments,
            'statuses' => TopicStatus::cases(),
            'assignmentStatuses' => AssignmentStatus::cases(),
        ]);
    }

    public function edit(Subject $subject): View
    {
        Gate::authorize('update', $subject);

        return view('subjects.edit', [
            'subject' => $subject,
        ]);
    }

    public function update(SubjectRequest $request, Subject $subject): RedirectResponse|\Illuminate\Http\JsonResponse
    {
        Gate::authorize('update', $subject);

        $subject->update($request->validated());

        if ($request->expectsJson()) {
            return response()->json([
                'status' => 'Subject updated successfully.',
                'subject' => [
                    'id' => $subject->id,
                    'name' => $subject->name,
                    'code' => $subject->code,
                    'color' => $subject->color,
                ],
            ]);
        }

        return redirect()
            ->route('subjects.show', $subject)
            ->with('status', 'Subject updated successfully.');
    }

    public function updateColor(Request $request, Subject $subject): RedirectResponse
    {
        Gate::authorize('update', $subject);

        $validated = $request->validate([
            'color' => ['required', 'string', 'regex:/^#[0-9A-Fa-f]{6}$/'],
        ]);

        $subject->update(['color' => $validated['color']]);

        return redirect()
            ->back()
            ->with('status', 'Subject color updated successfully.');
    }

    public function destroy(Subject $subject): RedirectResponse
    {
        Gate::authorize('delete', $subject);

        $subject->delete();

        return redirect()
            ->route('subjects.index')
            ->with('status', 'Subject and all its topics have been deleted.');
    }
}
