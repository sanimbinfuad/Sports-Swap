<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">My reports</h2>
    </x-slot>

    @php
        $badge = [
            'open' => 'bg-yellow-100 text-yellow-800',
            'under_review' => 'bg-blue-100 text-blue-800',
            'resolved' => 'bg-green-100 text-green-800',
            'dismissed' => 'bg-gray-200 text-gray-700',
        ];
    @endphp

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <x-flash-messages />

            <div class="overflow-x-auto rounded bg-white shadow-sm">
                <table class="min-w-full text-sm">
                    <thead class="bg-gray-50 text-left text-gray-600">
                        <tr>
                            <th class="px-4 py-3">Date</th>
                            <th class="px-4 py-3">Member</th>
                            <th class="px-4 py-3">Reason</th>
                            <th class="px-4 py-3">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y">
                        @forelse ($reports as $report)
                            <tr>
                                <td class="px-4 py-3">{{ $report->created_at->format('d M Y') }}</td>
                                <td class="px-4 py-3">{{ $report->reportedUser->name }}</td>
                                <td class="px-4 py-3">{{ $report->reasonLabel() }}</td>
                                <td class="px-4 py-3">
                                    <span class="rounded px-2 py-1 text-xs {{ $badge[$report->status] ?? 'bg-gray-200 text-gray-700' }}">
                                        {{ $report->statusLabel() }}
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-4 py-6 text-center text-gray-500">
                                    You have not filed any reports.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-4">{{ $reports->links() }}</div>
        </div>
    </div>
</x-app-layout>
