<?php

namespace App\Http\Controllers;

use App\Enums\AssignmentStatus;
use App\Enums\PlannerStatus;
use App\Enums\TopicStatus;
use App\Models\Assignment;
use App\Models\Material;
use App\Models\StudyPlan;
use App\Models\Topic;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Dashboard akademik pengguna. Tueuruh angka dihitung dari database.
     */
    public function __invoke(Request $request): View
    {
        $user = $request->user();

        $subjectsQuery = $user->subjects();

        $totalSubjects = (clone $subjectsQuery)->count();

        $topicQuery = fn () => Topic::query()
            ->whereHas('subject', fn ($query) => $query->where('user_id', $user->id));

        $totalTopics = $topicQuery()->count();
        $completedTopics = $topicQuery()->where('status', TopicStatus::Completed)->count();
        $inProgressTopics = $topicQuery()->where('status', TopicStatus::InProgress)->count();

        $progressPercent = $totalTopics > 0
            ? (int) round(($completedTopics / $totalTopics) * 100)
            : 0;

        $recentSubjects = $user->subjects()
            ->withCount([
                'topics',
                'topics as completed_topics_count' => fn ($query) => $query->where('status', TopicStatus::Completed),
            ])
            ->latest('updated_at')
            ->limit(5)
            ->get();

        $activeTopics = $topicQuery()
            ->where('status', TopicStatus::InProgress)
            ->with('subject')
            ->latest('updated_at')
            ->limit(5)
            ->get();

        $assignmentQuery = fn () => Assignment::query()
            ->whereHas('subject', fn ($query) => $query->where('user_id', $user->id));

        $activeAssignments = $assignmentQuery()
            ->where('status', '!=', AssignmentStatus::Completed)
            ->count();

        $upcomingDeadlines = $assignmentQuery()
            ->where('status', '!=', AssignmentStatus::Completed)
            ->where('deadline', '>=', now())
            ->where('deadline', '<=', now()->addDays(14))
            ->count();

        $upcomingAssignments = $assignmentQuery()
            ->where('status', '!=', AssignmentStatus::Completed)
            ->where('deadline', '>=', now())
            ->with('subject')
            ->orderBy('deadline')
            ->limit(5)
            ->get();

        $overdueAssignments = $assignmentQuery()
            ->where('status', '!=', AssignmentStatus::Completed)
            ->where('deadline', '<', now())
            ->count();

        $recentMaterials = Material::query()
            ->whereHas('subject', fn ($query) => $query->where('user_id', $user->id))
            ->with('subject')
            ->latest()
            ->limit(4)
            ->get();

        $recentAssignments = $assignmentQuery()
            ->with('subject')
            ->latest('updated_at')
            ->limit(4)
            ->get();

        $upcomingPlans = StudyPlan::query()
            ->whereHas('subject', fn ($query) => $query->where('user_id', $user->id))
            ->where('status', PlannerStatus::Planned)
            ->where('start_at', '>=', now())
            ->with('subject')
            ->orderBy('start_at')
            ->limit(4)
            ->get();

        $monthlyLabels = [];
        $monthlyValues = [];
        for ($i = 5; $i >= 0; $i--) {
            $date = now()->startOfMonth()->subMonths($i);
            $end = $date->copy()->endOfMonth();
            $count = Topic::query()
                ->whereHas('subject', fn ($query) => $query->where('user_id', $user->id))
                ->where('status', TopicStatus::Completed)
                ->where('updated_at', '<=', $end)
                ->count();
            $monthlyLabels[] = $date->format('M');
            $monthlyValues[] = $count;
        }

        return view('dashboard', [
            'monthlyLabels' => $monthlyLabels,
            'monthlyValues' => $monthlyValues,
            'user' => $user,
            'today' => now()->translatedFormat('l, d F Y'),
            'totalSubjects' => $totalSubjects,
            'totalTopics' => $totalTopics,
            'completedTopics' => $completedTopics,
            'inProgressTopics' => $inProgressTopics,
            'progressPercent' => $progressPercent,
            'recentSubjects' => $recentSubjects,
            'activeTopics' => $activeTopics,
            'activeAssignments' => $activeAssignments,
            'upcomingDeadlines' => $upcomingDeadlines,
            'upcomingAssignments' => $upcomingAssignments,
            'overdueAssignments' => $overdueAssignments,
            'recentMaterials' => $recentMaterials,
            'recentAssignments' => $recentAssignments,
            'upcomingPlans' => $upcomingPlans,
        ]);
    }
}
