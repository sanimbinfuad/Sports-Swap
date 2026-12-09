<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Member profile</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <x-flash-messages />

            <div class="rounded bg-white p-6 shadow-sm">
                <h3 class="text-2xl font-bold text-gray-800">{{ $member->name }}</h3>
                <p class="mt-1 text-sm text-gray-500">
                    {{ $member->city ?? 'Location not set' }} &middot; Member since {{ $member->created_at->format('M Y') }}
                </p>
                <p class="mt-4 text-gray-700">{{ $member->bio ?? 'This member has not written a bio yet.' }}</p>

                <div class="mt-6 flex flex-wrap items-center gap-3 border-t pt-4">
                    @if ($iBlockedThem)
                        <form method="POST" action="{{ route('members.unblock', $member) }}">
                            @csrf
                            @method('DELETE')
                            <button class="rounded border border-gray-600 px-4 py-2 text-sm text-gray-700 hover:bg-gray-50">
                                Unblock
                            </button>
                        </form>
                    @else
                        <form method="POST" action="{{ route('members.block', $member) }}"
                              onsubmit="return confirm('Block this member? They will no longer be able to see your profile.')">
                            @csrf
                            <button class="rounded border border-red-600 px-4 py-2 text-sm text-red-600 hover:bg-red-50">
                                Block
                            </button>
                        </form>
                    @endif

                    @if ($hasOpenReport)
                        <span class="text-sm text-gray-500">You have a pending report on this member.</span>
                    @else
                        <a href="{{ route('reports.create', $member) }}"
                           class="rounded bg-red-600 px-4 py-2 text-sm text-white hover:bg-red-700">Report</a>
                    @endif
                </div>
            </div>

            <a href="{{ route('members.index') }}" class="mt-4 inline-block text-sm text-indigo-600 hover:underline">
                &larr; Back to members
            </a>
        </div>
    </div>
</x-app-layout>
