<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Report {{ $member->name }}</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-xl mx-auto sm:px-6 lg:px-8">
            <div class="rounded bg-white p-6 shadow-sm">
                <p class="mb-4 text-sm text-gray-600">
                    Tell us what went wrong. Reports are reviewed by moderators.
                </p>

                <form method="POST" action="{{ route('reports.store', $member) }}">
                    @csrf

                    <div>
                        <x-input-label for="reason" value="Reason" />
                        <select id="reason" name="reason" required
                                class="mt-1 block w-full rounded border-gray-300 text-sm">
                            <option value="">Select a reason</option>
                            @foreach (\App\Models\UserReport::REASONS as $key => $label)
                                <option value="{{ $key }}" @selected(old('reason') === $key)>{{ $label }}</option>
                            @endforeach
                        </select>
                        <x-input-error :messages="$errors->get('reason')" class="mt-2" />
                    </div>

                    <div class="mt-4">
                        <x-input-label for="details" value="Details" />
                        <textarea id="details" name="details" rows="5" maxlength="1000"
                                  class="mt-1 block w-full rounded border-gray-300 text-sm">{{ old('details') }}</textarea>
                        <x-input-error :messages="$errors->get('details')" class="mt-2" />
                    </div>

                    <div class="mt-6 flex items-center gap-4">
                        <x-primary-button>Submit report</x-primary-button>
                        <a href="{{ route('members.show', $member) }}" class="text-sm text-gray-600 hover:underline">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
