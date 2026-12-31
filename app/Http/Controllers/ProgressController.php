<?php

namespace App\Http\Controllers;

use App\Enums\TopicStatus;
use App\Models\Topic;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProgressController extends Controller
{
    /**
     * Academic progress menyeluruh: dihitung dari topics completed, bukan jumlah berkas.
     */
    public function index(Request $request): View
    {
        $user = $request->user();

        $subjects = $user->subjects()
            ->withCount([
                'topics',
                'topics as completed_topics_count' => fn ($query) => $query->where('status', TopicStatus::Completed),
                'topics as in_progress_topics_count' => fn ($query) => $query->where('status', TopicStatus::InProgress),
                'assignments',
                'assignments as completed_assignments_count' => fn ($query) => $query->where('status', 'completed'),
            ])
            ->orderBy('name')
            ->get();

        $topicQuery = fn () => Topic::query()
            ->whereHas('subject', fn ($query) => $query->where('user_id', $user->id));

        $totalTopics = $topicQuery()->count();
        $completedTopics = $topicQuery()->where('status', TopicStatus::Completed)->count();
        $inProgressTopics = $topicQuery()->where('status', TopicStatus::InProgress)->count();
        $notStartedTopics = $topicQuery()->where('status', TopicStatus::NotStarted)->count();

        $progressPercent = $totalTopics > 0
            ? (int) round(($completedTopics / $totalTopics) * 100)
            : 0;

        $inProgressList = $topicQuery()
            ->where('status', TopicStatus::InProgress)
            ->with('subject')
            ->orderBy('updated_at', 'desc')
            ->limit(8)
            ->get();

        return view('progress.index', [
            'subjects' => $subjects,
            'totalTopics' => $totalTopics,
            'completedTopics' => $completedTopics,
            'inProgressTopics' => $inProgressTopics,
            'notStartedTopics' => $notStartedTopics,
            'remainingTopics' => $totalTopics - $completedTopics,
            'progressPercent' => $progressPercent,
            'inProgressList' => $inProgressList,
        ]);
    }
}
