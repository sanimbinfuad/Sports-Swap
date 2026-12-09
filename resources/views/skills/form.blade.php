@php($editing = isset($skill))

<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap items-center justify-between gap-4">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ $editing ? 'Edit Teachable Sport' : 'Add Teachable Sport' }}
            </h2>
            <a href="{{ route('skills.index') }}" class="text-sm text-gray-600 hover:text-gray-900 hover:underline">
                &larr; Back to My Skills
            </a>
        </div>
    </x-slot>

    <div class="py-10">
        <div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8">
            @if ($sports->isEmpty())
                <div class="rounded-lg bg-white p-6 shadow-sm">
                    <p class="text-sm text-gray-700">
                        You have already added every active sport in the catalogue to your teachable skills.
                    </p>
                    <a href="{{ route('skills.index') }}"
                       class="mt-4 inline-block text-sm font-medium text-indigo-600 hover:underline">
                        Return to My Skills
                    </a>
                </div>
            @else
                <form method="POST"
                      action="{{ $editing ? route('skills.update', $skill) : route('skills.store') }}"
                      class="space-y-6 rounded-lg bg-white p-6 shadow-sm">
                    @csrf
                    @if ($editing)
                        @method('PATCH')
                    @endif

                    <div>
                        <x-input-label for="sport_id" value="Sport" />
                        <select id="sport_id" name="sport_id" required
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                            <option value="">Choose a sport</option>
                            @foreach ($sports as $sport)
                                <option value="{{ $sport->id }}"
                                    @selected((string) old('sport_id', $skill->sport_id ?? '') === (string) $sport->id)>
                                    {{ $sport->name }} ({{ $sport->category->name }}){{ $sport->is_active ? '' : ' - Inactive' }}
                                </option>
                            @endforeach
                        </select>
                        <x-input-error class="mt-2" :messages="$errors->get('sport_id')" />
                    </div>

                    <div class="grid gap-6 sm:grid-cols-2">
                        <div>
                            <x-input-label for="proficiency_level" value="Proficiency Level" />
                            <select id="proficiency_level" name="proficiency_level" required
                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                <option value="">Select proficiency</option>
                                @foreach ($proficiencyLevels as $value => $label)
                                    <option value="{{ $value }}"
                                        @selected(old('proficiency_level', $skill->proficiency_level ?? '') === $value)>
                                        {{ $label }}
                                    </option>
                                @endforeach
                            </select>
                            <x-input-error class="mt-2" :messages="$errors->get('proficiency_level')" />
                        </div>

                        <div>
                            <x-input-label for="years_experience" value="Years of Experience" />
                            <x-text-input id="years_experience" name="years_experience" type="number"
                                          min="0" max="80" class="mt-1 block w-full"
                                          :value="old('years_experience', $skill->years_experience ?? 0)" required />
                            <x-input-error class="mt-2" :messages="$errors->get('years_experience')" />
                        </div>
                    </div>

                    <div>
                        <x-input-label for="qualifications" value="Qualifications & Credentials (optional)" />
                        <textarea id="qualifications" name="qualifications" rows="4"
                                  placeholder="e.g. University team player, coaching certificate, tournament experience..."
                                  class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">{{ old('qualifications', $skill->qualifications ?? '') }}</textarea>
                        <x-input-error class="mt-2" :messages="$errors->get('qualifications')" />
                    </div>

                    <div class="flex items-center gap-4">
                        <x-primary-button>
                            {{ $editing ? 'Update Skill' : 'Save Skill' }}
                        </x-primary-button>
                        <a href="{{ route('skills.index') }}" class="text-sm text-gray-600 hover:underline">
                            Cancel
                        </a>
                    </div>
                </form>
            @endif
        </div>
    </div>
</x-app-layout>
