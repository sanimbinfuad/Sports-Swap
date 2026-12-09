<?php

namespace App\Http\Requests;

use App\Models\UserSkill;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UserSkillRequest extends FormRequest
{
    public function authorize(): bool
    {
        $skill = $this->route('skill');

        if ($skill) {
            return $this->user()?->can('update', $skill) ?? false;
        }

        return $this->user() !== null;
    }

    public function rules(): array
    {
        $skill = $this->route('skill');

        $sportExistsRule = Rule::exists('sports', 'id');
        if (! $skill || (int) $this->input('sport_id') !== $skill->sport_id) {
            $sportExistsRule->where('is_active', true);
        }

        return [
            'sport_id' => [
                'required',
                'integer',
                $sportExistsRule,
                Rule::unique('user_skills', 'sport_id')
                    ->where('user_id', $this->user()->id)
                    ->ignore($skill),
            ],
            'proficiency_level' => [
                'required',
                'string',
                Rule::in(array_keys(UserSkill::PROFICIENCY_LEVELS)),
            ],
            'years_experience' => ['required', 'integer', 'min:0', 'max:80'],
            'qualifications' => ['nullable', 'string', 'max:1000'],
        ];
    }

    public function messages(): array
    {
        return [
            'sport_id.exists' => 'Please select an active sport from the catalogue.',
            'sport_id.unique' => 'You have already added this sport to your teachable skills.',
        ];
    }
}
