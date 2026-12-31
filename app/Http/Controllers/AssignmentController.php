<?php

namespace App\Http\Controllers;

use App\Enums\AssignmentStatus;
use App\Http\Requests\AssignmentRequest;
use App\Http\Requests\UpdateAssignmentStatusRequest;
use App\Models\Assignment;
use App\Models\Subject;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class AssignmentController extends Controller
{
    /**
     * Ringkasan semua assignments milik pengguna dengan pencarian dan filter.
     */
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));
        $subjectFilter = $request->integer('subject');
        $statusFilter = (string) $request->query('status', '');
        $overdueFilter = $request->query('filter') === 'overdue';

        $baseQuery = fn () => Assignment::query()
            ->whereHas('subject', fn ($query) => $query->where('user_id', $request->user()->id));

        $assignments = $baseQuery()
            ->with('subject')
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($inner) use ($search) {
                    $inner->where('title', 'like', '%'.$search.'%')
                        ->orWhere('description', 'like', '%'.$search.'%');
                });
            })
            ->when($subjectFilter > 0, fn ($query) => $query->where('subject_id', $subjectFilter))
            ->when(in_array($statusFilter, AssignmentStatus::values(), true), fn ($query) => $query->where('status', $statusFilter))
            ->when($overdueFilter, function ($query) {
                $query->where('status', '!=', AssignmentStatus::Completed)
                    ->where('deadline', '<', now());
            })
            ->orderBy('deadline')
            ->paginate(12)
            ->withQueryString();

        return view('assignments.index', [
            'assignments' => $assignments,
            'subjects' => $request->user()->subjects()->orderBy('name')->get(),
            'statuses' => AssignmentStatus::cases(),
            'search' => $search,
            'subjectFilter' => $subjectFilter,
            'statusFilter' => $statusFilter,
            'overdueFilter' => $overdueFilter,
            'totalOpen' => $baseQuery()->where('status', '!=', AssignmentStatus::Completed)->count(),
            'totalOverdue' => $baseQuery()->where('status', '!=', AssignmentStatus::Completed)->where('deadline', '<', now())->count(),
            'totalCompleted' => $baseQuery()->where('status', AssignmentStatus::Completed)->count(),
        ]);
    }

    public function store(AssignmentRequest $request, Subject $subject): RedirectResponse
    {
        Gate::authorize('update', $subject);

        $subject->assignments()->create([
            'title' => $request->validated('title'),
            'description' => $request->validated('description'),
            'deadline' => Carbon::parse($request->validated('deadline')),
            'status' => $request->validated('status'),
        ]);

        return redirect()
            ->route('subjects.show', $subject)
            ->with('status', 'Assignment added successfully.');
    }

    public function update(AssignmentRequest $request, Assignment $assignment): RedirectResponse
    {
        Gate::authorize('update', $assignment);

        $assignment->update([
            'title' => $request->validated('title'),
            'description' => $request->validated('description'),
            'deadline' => Carbon::parse($request->validated('deadline')),
            'status' => $request->validated('status'),
        ]);

        return redirect()
            ->route('subjects.show', $assignment->subject_id)
            ->with('status', 'Assignment updated successfully.');
    }

    public function updateStatus(UpdateAssignmentStatusRequest $request, Assignment $assignment): RedirectResponse
    {
        Gate::authorize('update', $assignment);

        $assignment->update(['status' => $request->validated('status')]);

        return redirect()
            ->route('subjects.show', $assignment->subject_id)
            ->with('status', "Assignment status \"{$assignment->title}\" updated.");
    }

    public function destroy(Assignment $assignment): RedirectResponse
    {
        Gate::authorize('delete', $assignment);

        $subjectId = $assignment->subject_id;
        $assignment->delete();

        return redirect()
            ->route('subjects.show', $subjectId)
            ->with('status', 'Assignment deleted successfully.');
    }
}
