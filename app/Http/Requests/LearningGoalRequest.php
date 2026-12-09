<?php

namespace App\Http\Requests;

use App\Models\LearningGoal;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class LearningGoalRequest extends FormRequest
{
    public function authorize(): bool
    {
        $goal = $this->route('goal');

        if ($goal) {
            return $this->user()?->can('update', $goal) ?? false;
        }

        return $this->user() !== null;
    }

    public function rules(): array
    {
        $goal = $this->route('goal');

        $sportExistsRule = Rule::exists('sports', 'id');
        if (! $goal || (int) $this->input('sport_id') !== $goal->sport_id) {
            $sportExistsRule->where('is_active', true);
        }

        return [
            'sport_id' => [
                'required',
                'integer',
                $sportExistsRule,
                Rule::unique('learning_goals', 'sport_id')
                    ->where('user_id', $this->user()->id)
                    ->ignore($goal),
            ],
            'current_ability' => [
                'required',
                'string',
                Rule::in(array_keys(LearningGoal::ABILITY_LEVELS)),
            ],
            'preferred_level' => [
                'required',
                'string',
                Rule::in(array_keys(LearningGoal::PREFERRED_LEVELS)),
            ],
            'objectives' => ['nullable', 'string', 'max:1000'],
        ];
    }

    public function messages(): array
    {
        return [
            'sport_id.exists' => 'Please select an active sport from the catalogue.',
            'sport_id.unique' => 'You already have a learning goal for this sport.',
        ];
    }
}
