<x-admin-layout title="User Reports">
    <div class="space-y-6">

        <div>
            <h1 class="text-2xl font-bold text-gray-900">User Reports</h1>
            <p class="mt-1 text-sm text-gray-600">
                Review and manage reports submitted by users.
            </p>
        </div>

        <x-flash-messages />

        {{-- Filters --}}
        <div class="rounded-lg border border-gray-200 bg-white p-5">
            <form method="GET" action="{{ route('admin.user-reports.index') }}"
                class="flex flex-col gap-4 md:flex-row">

                <div class="flex-1">
                    <label for="status" class="mb-1 block text-sm font-medium text-gray-700">
                        Report status
                    </label>

                    <select name="status" id="status"
                        class="w-full rounded-lg border-gray-300 shadow-sm">
                        <option value="">All statuses</option>

                        @foreach (['open', 'under_review', 'resolved', 'dismissed'] as $status)
                            <option value="{{ $status }}" @selected(request('status') === $status)>
                                {{ ucfirst(str_replace('_', ' ', $status)) }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="flex-1">
                    <label for="reason" class="mb-1 block text-sm font-medium text-gray-700">
                        Report reason
                    </label>

                    <select name="reason" id="reason"
                        class="w-full rounded-lg border-gray-300 shadow-sm">
                        <option value="">All reasons</option>

                        @foreach (\App\Models\UserReport::REASONS as $key => $label)
                            <option value="{{ $key }}" @selected(request('reason') === $key)>
                                {{ $label }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="flex items-end gap-2">
                    <button type="submit"
                        class="rounded-lg bg-indigo-600 px-5 py-2.5 text-sm font-medium text-white hover:bg-indigo-700">
                        Filter
                    </button>

                    <a href="{{ route('admin.user-reports.index') }}"
                        class="rounded-lg border border-gray-300 px-5 py-2.5 text-sm font-medium text-gray-700 hover:bg-gray-50">
                        Reset
                    </a>
                </div>
            </form>
        </div>

        {{-- Reports Table --}}
        <div class="overflow-hidden rounded-lg border border-gray-200 bg-white">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">

                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-semibold uppercase text-gray-500">
                                Report
                            </th>
                            <th class="px-6 py-3 text-left text-xs font-semibold uppercase text-gray-500">
                                Reporter
                            </th>
                            <th class="px-6 py-3 text-left text-xs font-semibold uppercase text-gray-500">
                                Reported User
                            </th>
                            <th class="px-6 py-3 text-left text-xs font-semibold uppercase text-gray-500">
                                Status
                            </th>
                            <th class="px-6 py-3 text-left text-xs font-semibold uppercase text-gray-500">
                                Date
                            </th>
                            <th class="px-6 py-3 text-right text-xs font-semibold uppercase text-gray-500">
                                Action
                            </th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-gray-200 bg-white">
                        @forelse ($reports as $report)
                            <tr class="hover:bg-gray-50">

                                <td class="px-6 py-4">
                                    <p class="font-medium text-gray-900">
                                        #{{ $report->id }}
                                    </p>
                                    <p class="text-sm text-gray-500">
                                        {{ $report->reasonLabel() }}
                                    </p>
                                </td>

                                <td class="px-6 py-4 text-sm text-gray-700">
                                    {{ $report->reporter?->name ?? 'Deleted user' }}
                                </td>

                                <td class="px-6 py-4 text-sm text-gray-700">
                                    {{ $report->reportedUser?->name ?? 'Deleted user' }}
                                </td>

                                <td class="px-6 py-4">
                                    @if ($report->status === 'open')
                                        <span class="rounded-full bg-yellow-100 px-3 py-1 text-xs font-medium text-yellow-800">
                                            Open
                                        </span>
                                    @elseif ($report->status === 'under_review')
                                        <span class="rounded-full bg-blue-100 px-3 py-1 text-xs font-medium text-blue-800">
                                            Under Review
                                        </span>
                                    @elseif ($report->status === 'resolved')
                                        <span class="rounded-full bg-green-100 px-3 py-1 text-xs font-medium text-green-800">
                                            Resolved
                                        </span>
                                    @else
                                        <span class="rounded-full bg-gray-100 px-3 py-1 text-xs font-medium text-gray-700">
                                            Dismissed
                                        </span>
                                    @endif
                                </td>

                                <td class="whitespace-nowrap px-6 py-4 text-sm text-gray-500">
                                    {{ $report->created_at->format('d M Y') }}
                                </td>

                                <td class="whitespace-nowrap px-6 py-4 text-right">
                                    <a href="{{ route('admin.user-reports.show', $report) }}"
                                        class="text-sm font-medium text-indigo-600 hover:text-indigo-900">
                                        Review
                                    </a>
                                </td>

                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-6 py-10 text-center text-sm text-gray-500">
                                    No reports found.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>

                </table>
            </div>

            @if ($reports->hasPages())
                <div class="border-t border-gray-200 px-6 py-4">
                    {{ $reports->links() }}
                </div>
            @endif
        </div>

    </div>
</x-admin-layout>
