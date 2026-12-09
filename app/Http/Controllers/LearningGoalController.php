<?php

namespace App\Http\Controllers;

use App\Http\Requests\LearningGoalRequest;
use App\Models\LearningGoal;
use App\Models\Sport;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class LearningGoalController extends Controller
{
    public function index(Request $request): View
    {
        $goals = $request->user()
            ->learningGoals()
            ->with('sport.category')
            ->latest()
            ->get();

        return view('goals.index', [
            'goals' => $goals,
        ]);
    }

    public function create(Request $request): View
    {
        $existingSportIds = $request->user()
            ->learningGoals()
            ->pluck('sport_id');

        $sports = Sport::active()
            ->with('category')
            ->whereNotIn('id', $existingSportIds)
            ->orderBy('name')
            ->get();

        return view('goals.form', [
            'goal' => null,
            'sports' => $sports,
            'abilityLevels' => LearningGoal::ABILITY_LEVELS,
            'preferredLevels' => LearningGoal::PREFERRED_LEVELS,
        ]);
    }

    public function store(LearningGoalRequest $request): RedirectResponse
    {
        $request->user()->learningGoals()->create($request->validated());

        return redirect()
            ->route('goals.index')
            ->with('status', 'Learning goal added.');
    }

    public function edit(Request $request, LearningGoal $goal): View
    {
        Gate::authorize('update', $goal);

        $otherSportIds = $request->user()
            ->learningGoals()
            ->where('id', '!=', $goal->id)
            ->pluck('sport_id');

        $sports = Sport::with('category')
            ->where(function ($query) use ($goal) {
                $query->active()->orWhere('id', $goal->sport_id);
            })
            ->whereNotIn('id', $otherSportIds)
            ->orderBy('name')
            ->get();

        return view('goals.form', [
            'goal' => $goal->load('sport.category'),
            'sports' => $sports,
            'abilityLevels' => LearningGoal::ABILITY_LEVELS,
            'preferredLevels' => LearningGoal::PREFERRED_LEVELS,
        ]);
    }

    public function update(LearningGoalRequest $request, LearningGoal $goal): RedirectResponse
    {
        Gate::authorize('update', $goal);

        $goal->update($request->validated());

        return redirect()
            ->route('goals.index')
            ->with('status', 'Learning goal updated.');
    }

    public function destroy(LearningGoal $goal): RedirectResponse
    {
        Gate::authorize('delete', $goal);

        $goal->delete();

        return redirect()
            ->route('goals.index')
            ->with('status', 'Learning goal removed.');
    }
}
