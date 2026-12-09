<?php

namespace App\Http\Controllers;

use App\Http\Requests\UserSkillRequest;
use App\Models\Sport;
use App\Models\UserSkill;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class SkillController extends Controller
{
    public function index(Request $request): View
    {
        $skills = $request->user()
            ->skills()
            ->with('sport.category')
            ->latest()
            ->get();

        return view('skills.index', [
            'skills' => $skills,
        ]);
    }

    public function create(Request $request): View
    {
        $existingSportIds = $request->user()
            ->skills()
            ->pluck('sport_id');

        $sports = Sport::active()
            ->with('category')
            ->whereNotIn('id', $existingSportIds)
            ->orderBy('name')
            ->get();

        return view('skills.form', [
            'skill' => null,
            'sports' => $sports,
            'proficiencyLevels' => UserSkill::PROFICIENCY_LEVELS,
        ]);
    }

    public function store(UserSkillRequest $request): RedirectResponse
    {
        $request->user()->skills()->create($request->validated());

        return redirect()
            ->route('skills.index')
            ->with('status', 'Teachable sport added.');
    }

    public function edit(Request $request, UserSkill $skill): View
    {
        Gate::authorize('update', $skill);

        $otherSportIds = $request->user()
            ->skills()
            ->where('id', '!=', $skill->id)
            ->pluck('sport_id');

        $sports = Sport::with('category')
            ->where(function ($query) use ($skill) {
                $query->active()->orWhere('id', $skill->sport_id);
            })
            ->whereNotIn('id', $otherSportIds)
            ->orderBy('name')
            ->get();

        return view('skills.form', [
            'skill' => $skill->load('sport.category'),
            'sports' => $sports,
            'proficiencyLevels' => UserSkill::PROFICIENCY_LEVELS,
        ]);
    }

    public function update(UserSkillRequest $request, UserSkill $skill): RedirectResponse
    {
        Gate::authorize('update', $skill);

        $skill->update($request->validated());

        return redirect()
            ->route('skills.index')
            ->with('status', 'Teachable sport updated.');
    }

    public function destroy(UserSkill $skill): RedirectResponse
    {
        Gate::authorize('delete', $skill);

        $skill->delete();

        return redirect()
            ->route('skills.index')
            ->with('status', 'Teachable sport removed.');
    }
}
