<?php

namespace App\Http\Controllers;

use App\Models\Assignment;
use App\Models\Material;
use App\Models\Subject;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SearchController extends Controller
{
    public function index(Request $request): View
    {
        $query = trim((string) $request->query('q', ''));
        $subjects = collect();
        $materials = collect();
        $assignments = collect();

        if ($query !== '' && $request->user()?->isUser()) {
            $subjects = Subject::query()
                ->where('user_id', $request->user()->id)
                ->where(function ($builder) use ($query) {
                    $builder->where('name', 'like', '%'.$query.'%')
                        ->orWhere('code', 'like', '%'.$query.'%')
                        ->orWhere('description', 'like', '%'.$query.'%');
                })
                ->orderBy('name')
                ->limit(10)
                ->get();

            $materials = Material::query()
                ->whereHas('subject', fn ($builder) => $builder->where('user_id', $request->user()->id))
                ->where(function ($builder) use ($query) {
                    $builder->where('title', 'like', '%'.$query.'%')
                        ->orWhere('original_name', 'like', '%'.$query.'%')
                        ->orWhere('description', 'like', '%'.$query.'%');
                })
                ->with('subject')
                ->latest()
                ->limit(10)
                ->get();

            $assignments = Assignment::query()
                ->whereHas('subject', fn ($builder) => $builder->where('user_id', $request->user()->id))
                ->where(function ($builder) use ($query) {
                    $builder->where('title', 'like', '%'.$query.'%')
                        ->orWhere('description', 'like', '%'.$query.'%');
                })
                ->with('subject')
                ->orderBy('deadline')
                ->limit(10)
                ->get();
        }

        return view('search.index', [
            'query' => $query,
            'subjects' => $subjects,
            'materials' => $materials,
            'assignments' => $assignments,
        ]);
    }
}
