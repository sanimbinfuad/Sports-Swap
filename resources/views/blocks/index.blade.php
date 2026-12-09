<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Blocked users</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <x-flash-messages />

            <div class="overflow-x-auto rounded bg-white shadow-sm">
                <table class="min-w-full text-sm">
                    <thead class="bg-gray-50 text-left text-gray-600">
                        <tr>
                            <th class="px-4 py-3">Name</th>
                            <th class="px-4 py-3">Blocked on</th>
                            <th class="px-4 py-3"></th>
                        </tr>
                    </thead>
                    <tbody class="divide-y">
                        @forelse ($blockedUsers as $blockedUser)
                            <tr>
                                <td class="px-4 py-3">{{ $blockedUser->name }}</td>
                                <td class="px-4 py-3">
                                    {{ \Carbon\Carbon::parse($blockedUser->pivot->created_at)->format('d M Y') }}
                                </td>
                                <td class="px-4 py-3 text-right">
                                    <form method="POST" action="{{ route('members.unblock', $blockedUser) }}" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button class="text-indigo-600 hover:underline">Unblock</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="px-4 py-6 text-center text-gray-500">
                                    You have not blocked anyone.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-4">{{ $blockedUsers->links() }}</div>
        </div>
    </div>
</x-app-layout>
