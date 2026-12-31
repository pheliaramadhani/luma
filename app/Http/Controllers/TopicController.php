<?php

namespace App\Http\Controllers;

use App\Http\Requests\TopicRequest;
use App\Http\Requests\UpdateTopicStatusRequest;
use App\Models\Subject;
use App\Models\Topic;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Gate;

class TopicController extends Controller
{
    public function store(TopicRequest $request, Subject $subject): RedirectResponse
    {
        Gate::authorize('update', $subject);

        $subject->topics()->create([
            'title' => $request->validated('title'),
            'description' => $request->validated('description'),
            'status' => $request->validated('status'),
        ]);

        return redirect()
            ->route('subjects.show', $subject)
            ->with('status', 'Topic added successfully.');
    }

    public function update(TopicRequest $request, Topic $topic): RedirectResponse
    {
        Gate::authorize('update', $topic);

        $topic->update([
            'title' => $request->validated('title'),
            'description' => $request->validated('description'),
            'status' => $request->validated('status'),
        ]);

        return redirect()
            ->route('subjects.show', $topic->subject_id)
            ->with('status', 'Topic updated successfully.');
    }

    public function updateStatus(UpdateTopicStatusRequest $request, Topic $topic): RedirectResponse
    {
        Gate::authorize('update', $topic);

        $topic->update(['status' => $request->validated('status')]);

        return redirect()
            ->route('subjects.show', $topic->subject_id)
            ->with('status', "Topic status \"{$topic->title}\" updated.");
    }

    public function destroy(Topic $topic): RedirectResponse
    {
        Gate::authorize('delete', $topic);

        $subjectId = $topic->subject_id;
        $topic->delete();

        return redirect()
            ->route('subjects.show', $subjectId)
            ->with('status', 'Topic deleted successfully.');
    }
}
