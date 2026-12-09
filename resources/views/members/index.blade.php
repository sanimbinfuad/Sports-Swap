<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Members</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <x-flash-messages />

            <form method="GET" class="mb-6 flex flex-wrap gap-2">
                <input type="text" name="q" value="{{ request('q') }}" placeholder="Search by name or city"
                       class="rounded border-gray-300 text-sm">
                <button class="rounded bg-indigo-600 px-4 py-2 text-sm text-white hover:bg-indigo-700">Search</button>
            </form>

            <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                @forelse ($members as $member)
                    <div class="rounded bg-white p-5 shadow-sm">
                        <h3 class="text-lg font-semibold text-gray-800">{{ $member->name }}</h3>
                        <p class="text-sm text-gray-500">{{ $member->city ?? 'Location not set' }}</p>
                        <p class="mt-2 text-sm text-gray-600">
                            {{ \Illuminate\Support\Str::limit($member->bio ?? 'No bio yet.', 100) }}
                        </p>
                        <a href="{{ route('members.show', $member) }}"
                           class="mt-3 inline-block text-sm text-indigo-600 hover:underline">View profile</a>
                    </div>
                @empty
                    <p class="text-gray-500">No members found.</p>
                @endforelse
            </div>

            <div class="mt-6">{{ $members->links() }}</div>
        </div>
    </div>
</x-app-layout>
