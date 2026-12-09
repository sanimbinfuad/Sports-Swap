@php($editing = isset($goal))

<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap items-center justify-between gap-4">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ $editing ? 'Edit Learning Goal' : 'Add Learning Goal' }}
            </h2>
            <a href="{{ route('goals.index') }}" class="text-sm text-gray-600 hover:text-gray-900 hover:underline">
                &larr; Back to Learning Goals
            </a>
        </div>
    </x-slot>

    <div class="py-10">
        <div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8">
            @if ($sports->isEmpty())
                <div class="rounded-lg bg-white p-6 shadow-sm">
                    <p class="text-sm text-gray-700">
                        You have already added every active sport in the catalogue to your learning goals.
                    </p>
                    <a href="{{ route('goals.index') }}"
                       class="mt-4 inline-block text-sm font-medium text-indigo-600 hover:underline">
                        Return to Learning Goals
                    </a>
                </div>
            @else
                <form method="POST"
                      action="{{ $editing ? route('goals.update', $goal) : route('goals.store') }}"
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
                                    @selected((string) old('sport_id', $goal->sport_id ?? '') === (string) $sport->id)>
                                    {{ $sport->name }} ({{ $sport->category->name }}){{ $sport->is_active ? '' : ' - Inactive' }}
                                </option>
                            @endforeach
                        </select>
                        <x-input-error class="mt-2" :messages="$errors->get('sport_id')" />
                    </div>

                    <div class="grid gap-6 sm:grid-cols-2">
                        <div>
                            <x-input-label for="current_ability" value="Current Ability" />
                            <select id="current_ability" name="current_ability" required
                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                <option value="">Select current ability</option>
                                @foreach ($abilityLevels as $value => $label)
                                    <option value="{{ $value }}"
                                        @selected(old('current_ability', $goal->current_ability ?? '') === $value)>
                                        {{ $label }}
                                    </option>
                                @endforeach
                            </select>
                            <x-input-error class="mt-2" :messages="$errors->get('current_ability')" />
                        </div>

                        <div>
                            <x-input-label for="preferred_level" value="Preferred / Target Level" />
                            <select id="preferred_level" name="preferred_level" required
                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                <option value="">Select preferred level</option>
                                @foreach ($preferredLevels as $value => $label)
                                    <option value="{{ $value }}"
                                        @selected(old('preferred_level', $goal->preferred_level ?? '') === $value)>
                                        {{ $label }}
                                    </option>
                                @endforeach
                            </select>
                            <x-input-error class="mt-2" :messages="$errors->get('preferred_level')" />
                        </div>
                    </div>

                    <div>
                        <x-input-label for="objectives" value="Learning Objectives (optional)" />
                        <textarea id="objectives" name="objectives" rows="4"
                                  placeholder="e.g. Learn footwork fundamentals, improve serve accuracy, prepare for casual matches..."
                                  class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">{{ old('objectives', $goal->objectives ?? '') }}</textarea>
                        <x-input-error class="mt-2" :messages="$errors->get('objectives')" />
                    </div>

                    <div class="flex items-center gap-4">
                        <x-primary-button>
                            {{ $editing ? 'Update Goal' : 'Save Goal' }}
                        </x-primary-button>
                        <a href="{{ route('goals.index') }}" class="text-sm text-gray-600 hover:underline">
                            Cancel
                        </a>
                    </div>
                </form>
            @endif
        </div>
    </div>
</x-app-layout>
