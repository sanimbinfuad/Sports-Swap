<x-admin-layout title="Moderation Log">
    <div class="space-y-6">

        <div>
            <h1 class="text-2xl font-bold text-gray-900">
                Moderation Log
            </h1>
            <p class="mt-1 text-sm text-gray-600">
                Review the history of administrative moderation actions.
            </p>
        </div>

        <x-flash-messages />

        {{-- Filters --}}
        <div class="rounded-lg border border-gray-200 bg-white p-5">
            <form method="GET"
                action="{{ route('admin.moderation-log.index') }}"
                class="grid gap-4 md:grid-cols-3">

                <div>
                    <label for="action"
                        class="mb-1 block text-sm font-medium text-gray-700">
                        Action Type
                    </label>

                    <select name="action" id="action"
                        class="w-full rounded-lg border-gray-300 shadow-sm">
                        <option value="">All Actions</option>

                        <option value="suspended" @selected(request('action') === 'suspended')>
                            Suspended
                        </option>

                        <option value="reactivated" @selected(request('action') === 'reactivated')>
                            Reactivated
                        </option>

                        <option value="report_under_review" @selected(request('action') === 'report_under_review')>
                            Report Under Review
                        </option>

                        <option value="report_resolved" @selected(request('action') === 'report_resolved')>
                            Report Resolved
                        </option>

                        <option value="report_dismissed" @selected(request('action') === 'report_dismissed')>
                            Report Dismissed
                        </option>
                    </select>
                </div>

                <div>
                    <label for="admin_id"
                        class="mb-1 block text-sm font-medium text-gray-700">
                        Admin ID
                    </label>

                    <input
                        type="number"
                        name="admin_id"
                        id="admin_id"
                        min="1"
                        value="{{ request('admin_id') }}"
                        placeholder="Enter admin ID"
                        class="w-full rounded-lg border-gray-300 shadow-sm"
                    >
                </div>

                <div>
                    <label for="user_id"
                        class="mb-1 block text-sm font-medium text-gray-700">
                        Affected User ID
                    </label>

                    <input
                        type="number"
                        name="user_id"
                        id="user_id"
                        min="1"
                        value="{{ request('user_id') }}"
                        placeholder="Enter user ID"
                        class="w-full rounded-lg border-gray-300 shadow-sm"
                    >
                </div>

                <div class="flex gap-2 md:col-span-3">
                    <button type="submit"
                        class="rounded-lg bg-indigo-600 px-5 py-2.5 text-sm font-medium text-white hover:bg-indigo-700">
                        Apply Filters
                    </button>

                    <a href="{{ route('admin.moderation-log.index') }}"
                        class="rounded-lg border border-gray-300 px-5 py-2.5 text-sm font-medium text-gray-700 hover:bg-gray-50">
                        Reset
                    </a>
                </div>
            </form>
        </div>

        {{-- Moderation Actions --}}
        <div class="overflow-hidden rounded-lg border border-gray-200 bg-white">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">

                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-semibold uppercase text-gray-500">
                                Action
                            </th>

                            <th class="px-6 py-3 text-left text-xs font-semibold uppercase text-gray-500">
                                Admin
                            </th>

                            <th class="px-6 py-3 text-left text-xs font-semibold uppercase text-gray-500">
                                Affected User
                            </th>

                            <th class="px-6 py-3 text-left text-xs font-semibold uppercase text-gray-500">
                                Related Report
                            </th>

                            <th class="px-6 py-3 text-left text-xs font-semibold uppercase text-gray-500">
                                Reason
                            </th>

                            <th class="px-6 py-3 text-left text-xs font-semibold uppercase text-gray-500">
                                Date
                            </th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-gray-200 bg-white">

                        @forelse ($actions as $entry)
                            <tr class="hover:bg-gray-50">

                                <td class="whitespace-nowrap px-6 py-4">
                                    <span class="rounded-full bg-indigo-50 px-3 py-1 text-xs font-medium text-indigo-700">
                                        {{ $entry->actionLabel() }}
                                    </span>
                                </td>

                                <td class="px-6 py-4 text-sm text-gray-700">
                                    {{ $entry->admin?->name ?? 'Deleted admin' }}
                                </td>

                                <td class="px-6 py-4 text-sm text-gray-700">
                                    {{ $entry->user?->name ?? 'Deleted user' }}
                                </td>

                                <td class="px-6 py-4 text-sm text-gray-700">
                                    @if ($entry->report)
                                        <a href="{{ route('admin.user-reports.show', $entry->report) }}"
                                            class="font-medium text-indigo-600 hover:text-indigo-800">
                                            #{{ $entry->report->id }}
                                        </a>
                                    @else
                                        —
                                    @endif
                                </td>

                                <td class="max-w-xs px-6 py-4 text-sm text-gray-600">
                                    <p class="whitespace-pre-line">
                                        {{ $entry->reason ?: 'No reason recorded.' }}
                                    </p>
                                </td>

                                <td class="whitespace-nowrap px-6 py-4 text-sm text-gray-500">
                                    {{ $entry->created_at->format('d M Y, h:i A') }}
                                </td>

                            </tr>

                        @empty
                            <tr>
                                <td colspan="6"
                                    class="px-6 py-10 text-center text-sm text-gray-500">
                                    No moderation actions recorded yet.
                                </td>
                            </tr>
                        @endforelse

                    </tbody>
                </table>
            </div>

            @if ($actions->hasPages())
                <div class="border-t border-gray-200 px-6 py-4">
                    {{ $actions->links() }}
                </div>
            @endif
        </div>

        <p class="text-sm text-gray-500">
            Showing {{ $actions->firstItem() ?? 0 }}-{{ $actions->lastItem() ?? 0 }}
            of {{ $actions->total() }} moderation actions.
        </p>

    </div>
</x-admin-layout>
