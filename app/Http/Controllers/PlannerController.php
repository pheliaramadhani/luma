<?php

namespace App\Http\Controllers;

use App\Enums\PlannerStatus;
use App\Http\Requests\StudyPlanRequest;
use App\Http\Requests\UpdatePlannerStatusRequest;
use App\Models\Assignment;
use App\Models\StudyPlan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;
use Throwable;

class PlannerController extends Controller
{
    /**
     * Kalender bulanan: study plans pengguna dan deadline assignments.
     */
    public function index(Request $request): View
    {
        $user = $request->user();
        $month = $this->resolveMonth($request->query('month'));

        $weekStartDay = $user->week_starts_on === 'sunday' ? Carbon::SUNDAY : Carbon::MONDAY;
        $weekEndDay = $weekStartDay === Carbon::SUNDAY ? Carbon::SATURDAY : Carbon::SUNDAY;
        $gridStart = $month->copy()->startOfMonth()->startOfWeek($weekStartDay);
        $gridEnd = $month->copy()->endOfMonth()->endOfWeek($weekEndDay);

        $plans = StudyPlan::query()
            ->whereHas('subject', fn ($query) => $query->where('user_id', $user->id))
            ->whereBetween('start_at', [$gridStart, $gridEnd])
            ->with('subject')
            ->orderBy('start_at')
            ->get();

        $deadlines = Assignment::query()
            ->whereHas('subject', fn ($query) => $query->where('user_id', $user->id))
            ->whereBetween('deadline', [$gridStart, $gridEnd])
            ->with('subject')
            ->orderBy('deadline')
            ->get();

        $events = [];

        foreach ($plans as $plan) {
            $events[$plan->start_at->format('Y-m-d')]['plans'][] = $plan;
        }

        foreach ($deadlines as $assignment) {
            $events[$assignment->deadline->format('Y-m-d')]['deadlines'][] = $assignment;
        }

        $days = [];

        for ($cursor = $gridStart->copy(); $cursor->lte($gridEnd); $cursor->addDay()) {
            $key = $cursor->format('Y-m-d');

            $days[] = [
                'date' => $cursor->copy(),
                'inMonth' => $cursor->month === $month->month && $cursor->year === $month->year,
                'isToday' => $cursor->isToday(),
                'plans' => $events[$key]['plans'] ?? [],
                'deadlines' => $events[$key]['deadlines'] ?? [],
            ];
        }

        $monthPlans = $plans
            ->filter(fn (StudyPlan $plan) => $plan->start_at->format('Y-m') === $month->format('Y-m'))
            ->values();

        $upcomingPlans = StudyPlan::query()
            ->whereHas('subject', fn ($query) => $query->where('user_id', $user->id))
            ->where('status', PlannerStatus::Planned)
            ->where('start_at', '>=', now())
            ->with('subject')
            ->orderBy('start_at')
            ->limit(5)
            ->get();

        return view('planner.index', [
            'month' => $month,
            'prevMonth' => $month->copy()->subMonth()->format('Y-m'),
            'nextMonth' => $month->copy()->addMonth()->format('Y-m'),
            'days' => $days,
            'monthPlans' => $monthPlans,
            'upcomingPlans' => $upcomingPlans,
            'subjects' => $user->subjects()->orderBy('name')->get(),
            'statuses' => PlannerStatus::cases(),
        ]);
    }

    public function store(StudyPlanRequest $request): RedirectResponse
    {
        $subject = $request->user()->subjects()->findOrFail($request->validated('subject_id'));
        Gate::authorize('update', $subject);
        $startAt = Carbon::parse($request->validated('start_at'));

        $subject->studyPlans()->create([
            'title' => $request->validated('title'),
            'notes' => $request->validated('notes'),
            'start_at' => $startAt,
            'end_at' => Carbon::parse($request->validated('end_at')),
            'status' => $request->validated('status'),
        ]);

        return redirect()
            ->route('planner.index', ['month' => $startAt->format('Y-m')])
            ->with('status', 'Study plan added successfully.');
    }

    public function update(StudyPlanRequest $request, StudyPlan $plan): RedirectResponse
    {
        Gate::authorize('update', $plan);

        $startAt = Carbon::parse($request->validated('start_at'));

        $plan->update([
            'title' => $request->validated('title'),
            'notes' => $request->validated('notes'),
            'start_at' => $startAt,
            'end_at' => Carbon::parse($request->validated('end_at')),
            'status' => $request->validated('status'),
        ]);

        return redirect()
            ->route('planner.index', ['month' => $startAt->format('Y-m')])
            ->with('status', 'Study plan updated successfully.');
    }

    public function updateStatus(UpdatePlannerStatusRequest $request, StudyPlan $plan): RedirectResponse
    {
        Gate::authorize('update', $plan);

        $plan->update(['status' => $request->validated('status')]);

        return redirect()
            ->route('planner.index', ['month' => $plan->start_at->format('Y-m')])
            ->with('status', "Study plan status \"{$plan->title}\" updated.");
    }

    public function destroy(StudyPlan $plan): RedirectResponse
    {
        Gate::authorize('delete', $plan);

        $month = $plan->start_at->format('Y-m');
        $plan->delete();

        return redirect()
            ->route('planner.index', ['month' => $month])
            ->with('status', 'Study plan deleted successfully.');
    }

    private function resolveMonth(mixed $value): Carbon
    {
        if (is_string($value) && preg_match('/^\d{4}-(0[1-9]|1[0-2])$/', $value)) {
            try {
                return Carbon::createFromFormat('!Y-m', $value)->startOfMonth();
            } catch (Throwable) {
                // Abaikan nilai tidak valid dan pakai bulan berjalan.
            }
        }

        return now()->startOfMonth();
    }
}
