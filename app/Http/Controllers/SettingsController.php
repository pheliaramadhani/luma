<?php

namespace App\Http\Controllers;

use App\Enums\AssignmentStatus;
use App\Models\Assignment;
use App\Models\Material;
use App\Models\Note;
use App\Models\StudyPlan;
use App\Models\Subject;
use App\Models\Topic;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class SettingsController extends Controller
{
    /**
     * Halaman pengaturan aplikasi untuk pengguna.
     */
    public function index(Request $request): View
    {
        $user = $request->user();

        $subjectIds = $user->subjects()->pluck('id');

        return view('settings.index', [
            'user' => $user,
            'stats' => [
                'subjects' => $subjectIds->count(),
                'topics' => Topic::whereIn('subject_id', $subjectIds)->count(),
                'assignments' => Assignment::whereIn('subject_id', $subjectIds)->count(),
                'assignments_open' => Assignment::whereIn('subject_id', $subjectIds)->where('status', '!=', AssignmentStatus::Completed)->count(),
                'assignments_overdue' => Assignment::whereIn('subject_id', $subjectIds)->where('status', '!=', AssignmentStatus::Completed)->where('deadline', '<', now())->count(),
                'materials' => Material::whereIn('subject_id', $subjectIds)->count(),
                'notes' => Note::whereIn('material_id', Material::whereIn('subject_id', $subjectIds)->pluck('id'))->count(),
                'plans' => StudyPlan::whereIn('subject_id', $subjectIds)->count(),
            ],
        ]);
    }

    public function update(Request $request): RedirectResponse|\Illuminate\Http\JsonResponse
    {
        $validated = $request->validate([
            'theme' => ['nullable', 'string', 'in:light,dark,system,dusk,ivory'],
            'week_starts_on' => ['nullable', 'string', 'in:monday,sunday'],
            'time_format' => ['nullable', 'string', 'in:12h,24h'],
        ]);

        $request->user()->fill(array_filter($validated, fn ($value) => $value !== null))->save();

        if ($request->expectsJson()) {
            return response()->json([
                'status' => 'Settings updated successfully.',
                'preferences' => $request->user()->only(['theme', 'week_starts_on', 'time_format']),
            ]);
        }

        return redirect()
            ->route('settings.index')
            ->with('status', 'Settings updated successfully.');
    }

    public function logoutOtherDevices(Request $request): RedirectResponse
    {
        $request->validate([
            'password' => ['required', 'current_password'],
        ]);

        Auth::logoutOtherDevices($request->validated('password'));

        return redirect()
            ->route('settings.index')
            ->with('status', 'Other sessions have been signed out.');
    }

    public function destroy(Request $request): RedirectResponse
    {
        $request->validate([
            'password' => ['required', 'current_password'],
        ]);

        $user = $request->user();

        Auth::logout();

        $user->delete();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()
            ->route('home')
            ->with('status', 'Account deleted successfully.');
    }
}