<x-admin-layout title="Review User Report">
    <div class="space-y-6">

        {{-- Page Header --}}
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div>
                <h1 class="text-2xl font-bold text-gray-900">
                    Review Report #{{ $report->id }}
                </h1>
                <p class="mt-1 text-sm text-gray-600">
                    Review the submitted complaint and take appropriate action.
                </p>
            </div>

            <a href="{{ route('admin.user-reports.index') }}"
                class="rounded-lg border border-gray-300 px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50">
                Back to Reports
            </a>
        </div>

        <x-flash-messages />

        @if ($errors->any())
            <div class="rounded-lg bg-red-50 p-4 text-sm text-red-700">
                <ul class="list-inside list-disc">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- Report Information --}}
        <div class="rounded-lg border border-gray-200 bg-white p-6">
            <div class="flex flex-wrap items-center justify-between gap-3">
                <h2 class="text-lg font-semibold text-gray-900">
                    Report Information
                </h2>

                <span class="rounded-full bg-gray-100 px-3 py-1 text-sm font-medium text-gray-700">
                    {{ $report->statusLabel() }}
                </span>
            </div>

            <div class="mt-6 grid gap-5 sm:grid-cols-2">
                <div>
                    <p class="text-xs font-medium uppercase text-gray-500">Report ID</p>
                    <p class="mt-1 text-sm text-gray-900">#{{ $report->id }}</p>
                </div>

                <div>
                    <p class="text-xs font-medium uppercase text-gray-500">Reason</p>
                    <p class="mt-1 text-sm text-gray-900">{{ $report->reasonLabel() }}</p>
                </div>

                <div>
                    <p class="text-xs font-medium uppercase text-gray-500">Submitted</p>
                    <p class="mt-1 text-sm text-gray-900">
                        {{ $report->created_at->format('d M Y, h:i A') }}
                    </p>
                </div>

                <div>
                    <p class="text-xs font-medium uppercase text-gray-500">Last Updated</p>
                    <p class="mt-1 text-sm text-gray-900">
                        {{ $report->updated_at->format('d M Y, h:i A') }}
                    </p>
                </div>
            </div>

            <div class="mt-6 border-t border-gray-100 pt-5">
                <p class="text-xs font-medium uppercase text-gray-500">
                    Additional Details
                </p>

                <p class="mt-2 whitespace-pre-line text-sm leading-6 text-gray-700">
                    {{ $report->details ?: 'No additional details provided.' }}
                </p>
            </div>
        </div>

        {{-- Reporter and Reported User --}}
        <div class="grid gap-6 md:grid-cols-2">

            <div class="rounded-lg border border-gray-200 bg-white p-6">
                <h2 class="text-lg font-semibold text-gray-900">Reporter</h2>

                @if ($report->reporter)
                    <p class="mt-4 font-medium text-gray-900">
                        {{ $report->reporter->name }}
                    </p>
                    <p class="mt-1 text-sm text-gray-500">
                        {{ $report->reporter->email }}
                    </p>
                @else
                    <p class="mt-4 text-sm text-gray-500">
                        This user's account has been deleted.
                    </p>
                @endif
            </div>

            <div class="rounded-lg border border-gray-200 bg-white p-6">
                <h2 class="text-lg font-semibold text-gray-900">Reported User</h2>

                @if ($report->reportedUser)
                    <p class="mt-4 font-medium text-gray-900">
                        {{ $report->reportedUser->name }}
                    </p>
                    <p class="mt-1 text-sm text-gray-500">
                        {{ $report->reportedUser->email }}
                    </p>

                    <a href="{{ route('admin.users.show', $report->reportedUser) }}"
                        class="mt-3 inline-block text-sm font-medium text-indigo-600 hover:text-indigo-800">
                        View User Profile
                    </a>
                @else
                    <p class="mt-4 text-sm text-gray-500">
                        This user's account has been deleted.
                    </p>
                @endif
            </div>

        </div>

        {{-- Administrative Notes --}}
        @if ($report->admin_note)
            <div class="rounded-lg border border-gray-200 bg-white p-6">
                <h2 class="text-lg font-semibold text-gray-900">
                    Previous Administrative Notes
                </h2>

                <p class="mt-4 whitespace-pre-line text-sm leading-6 text-gray-700">{{ $report->admin_note }}</p>
            </div>
        @endif

        {{-- Report Status Management --}}
        <div class="rounded-lg border border-gray-200 bg-white p-6">
            <h2 class="text-lg font-semibold text-gray-900">Manage Report</h2>

            @if ($report->isClosed())
                <div class="mt-4 rounded-lg bg-gray-50 p-4">
                    <p class="font-medium text-gray-800">
                        This report is closed.
                    </p>

                    <p class="mt-2 text-sm text-gray-600">
                        It cannot be modified again.
                    </p>

                    @if ($report->reviewer)
                        <p class="mt-3 text-sm text-gray-600">
                            Reviewed by: {{ $report->reviewer->name }}
                        </p>
                    @endif

                    @if ($report->resolved_at)
                        <p class="mt-1 text-sm text-gray-600">
                            Closed on: {{ $report->resolved_at->format('d M Y, h:i A') }}
                        </p>
                    @endif
                </div>
            @else
                <form method="POST"
                    action="{{ route('admin.user-reports.update', $report) }}"
                    class="mt-5 space-y-4">

                    @csrf
                    @method('PATCH')

                    <div>
                        <label for="status"
                            class="mb-1 block text-sm font-medium text-gray-700">
                            New Status
                        </label>

                        <select name="status" id="status" required
                            class="w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">

                            <option value="under_review"
                                @selected(old('status', $report->status) === 'under_review')>
                                Under Review
                            </option>

                            <option value="resolved"
                                @selected(old('status', $report->status) === 'resolved')>
                                Resolved
                            </option>

                            <option value="dismissed"
                                @selected(old('status', $report->status) === 'dismissed')>
                                Dismissed
                            </option>
                        </select>
                    </div>

                    <div>
                        <label for="admin_note"
                            class="mb-1 block text-sm font-medium text-gray-700">
                            Administrative Note
                        </label>

                        <textarea
                            name="admin_note"
                            id="admin_note"
                            rows="4"
                            required
                            minlength="5"
                            maxlength="1000"
                            class="w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                            placeholder="Explain your review decision..."
                        >{{ old('admin_note') }}</textarea>

                        <p class="mt-1 text-xs text-gray-500">
                            Minimum 5 characters. New notes will be added to previous administrative notes and recorded in the moderation history.
                        </p>
                    </div>

                    <button type="submit"
                        onclick="return confirm('Are you sure you want to update this report?')"
                        class="rounded-lg bg-indigo-600 px-5 py-2.5 text-sm font-medium text-white hover:bg-indigo-700">
                        Update Report
                    </button>
                </form>
            @endif
        </div>

        {{-- Moderation History --}}
        <div class="rounded-lg border border-gray-200 bg-white p-6">
            <h2 class="text-lg font-semibold text-gray-900">
                Moderation History
            </h2>

            <div class="mt-4 space-y-4">
                @forelse ($history as $entry)
                    <div class="border-l-4 border-indigo-400 pl-4">
                        <p class="font-medium text-gray-900">
                            {{ $entry->actionLabel() }}
                        </p>

                        <p class="mt-1 text-sm text-gray-600">
                            Admin: {{ $entry->admin?->name ?? 'Deleted admin' }}
                        </p>

                        <p class="mt-1 whitespace-pre-line text-sm text-gray-700">
                            {{ $entry->reason ?: 'No reason recorded.' }}
                        </p>

                        <p class="mt-1 text-xs text-gray-400">
                            {{ $entry->created_at->format('d M Y, h:i A') }}
                        </p>
                    </div>
                @empty
                    <p class="text-sm text-gray-500">
                        No moderation history recorded for this report.
                    </p>
                @endforelse
            </div>
        </div>

    </div>
</x-admin-layout>
