<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap items-center justify-between gap-4">
            <div>
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                    My Learning Goals
                </h2>
                <p class="mt-1 text-sm text-gray-500">
                    Sports you want to learn and the level you are aiming for.
                </p>
            </div>
            <a href="{{ route('goals.create') }}"
               class="inline-flex items-center rounded-md bg-indigo-600 px-4 py-2 text-sm font-medium text-white shadow-sm hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2">
                Add Learning Goal
            </a>
        </div>
    </x-slot>

    <div class="py-10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            @if (session('status'))
                <div class="mb-6 rounded-md bg-green-100 p-4 text-sm text-green-800">
                    {{ session('status') }}
                </div>
            @endif

            @if ($goals->isEmpty())
                <div class="rounded-lg bg-white p-10 text-center shadow-sm">
                    <h3 class="text-lg font-semibold text-gray-800">No learning goals yet</h3>
                    <p class="mt-2 text-sm text-gray-600">
                        List the sports you want to learn so Sports Swap can match you with coaches.
                    </p>
                    <div class="mt-6">
                        <a href="{{ route('goals.create') }}"
                           class="inline-flex items-center rounded-md bg-indigo-600 px-4 py-2 text-sm font-medium text-white shadow-sm hover:bg-indigo-700">
                            Add your first goal
                        </a>
                    </div>
                </div>
            @else
                <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach ($goals as $goal)
                        <div class="flex flex-col justify-between rounded-lg border border-gray-200 bg-white p-6 shadow-sm">
                            <div>
                                <div class="flex items-center justify-between gap-2">
                                    <span class="text-xs font-medium uppercase tracking-wide text-indigo-600">
                                        {{ $goal->sport->category->name }}
                                    </span>
                                    @unless ($goal->sport->is_active)
                                        <span class="rounded bg-gray-200 px-2 py-0.5 text-xs font-medium text-gray-700">
                                            Inactive Sport
                                        </span>
                                    @endunless
                                </div>

                                <h3 class="mt-1 text-lg font-semibold text-gray-900">
                                    {{ $goal->sport->name }}
                                </h3>

                                <div class="mt-3 flex flex-wrap gap-2">
                                    <span class="inline-flex items-center rounded-full bg-gray-100 px-2.5 py-1 text-xs font-medium text-gray-700">
                                        Current: {{ $goal->current_ability_label }}
                                    </span>
                                    <span class="inline-flex items-center rounded-full bg-emerald-50 px-2.5 py-1 text-xs font-medium text-emerald-700">
                                        Preferred: {{ $goal->preferred_level_label }}
                                    </span>
                                </div>

                                <div class="mt-4">
                                    <p class="text-xs font-medium uppercase tracking-wide text-gray-500">Objectives</p>
                                    <p class="mt-1 text-sm text-gray-600 whitespace-pre-line">
                                        {{ $goal->objectives ?: 'No specific objectives listed.' }}
                                    </p>
                                </div>
                            </div>

                            <div class="mt-6 flex items-center justify-end gap-4 border-t border-gray-100 pt-4 text-sm">
                                <a href="{{ route('goals.edit', $goal) }}"
                                   class="font-medium text-indigo-600 hover:text-indigo-800 hover:underline">
                                    Edit
                                </a>
                                <form method="POST" action="{{ route('goals.destroy', $goal) }}"
                                      onsubmit="return confirm('Remove {{ addslashes($goal->sport->name) }} from your learning goals?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="font-medium text-red-600 hover:text-red-800 hover:underline">
                                        Remove
                                    </button>
                                </form>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
