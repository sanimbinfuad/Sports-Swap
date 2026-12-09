<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap items-center justify-between gap-4">
            <div>
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                    My Teachable Skills
                </h2>
                <p class="mt-1 text-sm text-gray-500">
                    Sports you can coach and share with other members.
                </p>
            </div>
            <a href="{{ route('skills.create') }}"
               class="inline-flex items-center rounded-md bg-indigo-600 px-4 py-2 text-sm font-medium text-white shadow-sm hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2">
                Add Teachable Sport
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

            @if ($skills->isEmpty())
                <div class="rounded-lg bg-white p-10 text-center shadow-sm">
                    <h3 class="text-lg font-semibold text-gray-800">No teachable sports yet</h3>
                    <p class="mt-2 text-sm text-gray-600">
                        Add the sports you know well so partners looking to learn can match with you.
                    </p>
                    <div class="mt-6">
                        <a href="{{ route('skills.create') }}"
                           class="inline-flex items-center rounded-md bg-indigo-600 px-4 py-2 text-sm font-medium text-white shadow-sm hover:bg-indigo-700">
                            Add your first skill
                        </a>
                    </div>
                </div>
            @else
                <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach ($skills as $skill)
                        <div class="flex flex-col justify-between rounded-lg border border-gray-200 bg-white p-6 shadow-sm">
                            <div>
                                <div class="flex items-center justify-between gap-2">
                                    <span class="text-xs font-medium uppercase tracking-wide text-indigo-600">
                                        {{ $skill->sport->category->name }}
                                    </span>
                                    @unless ($skill->sport->is_active)
                                        <span class="rounded bg-gray-200 px-2 py-0.5 text-xs font-medium text-gray-700">
                                            Inactive Sport
                                        </span>
                                    @endunless
                                </div>

                                <h3 class="mt-1 text-lg font-semibold text-gray-900">
                                    {{ $skill->sport->name }}
                                </h3>

                                <div class="mt-3 flex flex-wrap gap-2">
                                    <span class="inline-flex items-center rounded-full bg-indigo-50 px-2.5 py-1 text-xs font-medium text-indigo-700">
                                        Proficiency: {{ $skill->proficiency_label }}
                                    </span>
                                    <span class="inline-flex items-center rounded-full bg-gray-100 px-2.5 py-1 text-xs font-medium text-gray-700">
                                        {{ $skill->years_experience }} {{ \Illuminate\Support\Str::plural('year', $skill->years_experience) }} experience
                                    </span>
                                </div>

                                <div class="mt-4">
                                    <p class="text-xs font-medium uppercase tracking-wide text-gray-500">Qualifications</p>
                                    <p class="mt-1 text-sm text-gray-600 whitespace-pre-line">
                                        {{ $skill->qualifications ?: 'No qualifications listed.' }}
                                    </p>
                                </div>
                            </div>

                            <div class="mt-6 flex items-center justify-end gap-4 border-t border-gray-100 pt-4 text-sm">
                                <a href="{{ route('skills.edit', $skill) }}"
                                   class="font-medium text-indigo-600 hover:text-indigo-800 hover:underline">
                                    Edit
                                </a>
                                <form method="POST" action="{{ route('skills.destroy', $skill) }}"
                                      onsubmit="return confirm('Remove {{ addslashes($skill->sport->name) }} from your teachable skills?');">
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
