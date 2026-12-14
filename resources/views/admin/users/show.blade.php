<x-admin-layout title="User Details">
    <div class="space-y-6">

        {{-- Page Header --}}
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div>
                <h1 class="text-2xl font-bold text-gray-900">User Details</h1>
                <p class="mt-1 text-sm text-gray-600">
                    Review account information and moderation activity.
                </p>
            </div>

            <a href="{{ route('admin.users.index') }}"
                class="rounded-lg border border-gray-300 px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50">
                Back to Users
            </a>
        </div>

        <x-flash-messages />

        {{-- Validation Errors --}}
        @if ($errors->any())
            <div class="rounded-lg bg-red-50 p-4 text-sm text-red-700">
                <ul class="list-inside list-disc">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- Account Information --}}
        <div class="rounded-lg border border-gray-200 bg-white p-6">
            <div class="flex flex-wrap items-start justify-between gap-4">
                <div>
                    <h2 class="text-xl font-semibold text-gray-900">
                        {{ $user->name }}
                    </h2>
                    <p class="mt-1 text-sm text-gray-500">{{ $user->email }}</p>
                </div>

                <div class="flex flex-wrap gap-2">
                    <span class="rounded-full bg-gray-100 px-3 py-1 text-xs font-medium text-gray-700">
                        {{ ucfirst($user->role) }}
                    </span>

                    @if ($user->status === 'active')
                        <span class="rounded-full bg-green-100 px-3 py-1 text-xs font-medium text-green-800">
                            Active
                        </span>
                    @elseif ($user->status === 'suspended')
                        <span class="rounded-full bg-red-100 px-3 py-1 text-xs font-medium text-red-800">
                            Suspended
                        </span>
                    @else
                        <span class="rounded-full bg-gray-100 px-3 py-1 text-xs font-medium text-gray-700">
                            {{ ucfirst($user->status) }}
                        </span>
                    @endif
                </div>
            </div>

            <div class="mt-6 grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
                <div>
                    <p class="text-xs font-medium uppercase text-gray-500">Phone</p>
                    <p class="mt-1 text-sm text-gray-900">{{ $user->phone ?: 'Not provided' }}</p>
                </div>

                <div>
                    <p class="text-xs font-medium uppercase text-gray-500">City</p>
                    <p class="mt-1 text-sm text-gray-900">{{ $user->city ?: 'Not provided' }}</p>
                </div>

                <div>
                    <p class="text-xs font-medium uppercase text-gray-500">User ID</p>
                    <p class="mt-1 text-sm text-gray-900">{{ $user->id }}</p>
                </div>

                <div>
                    <p class="text-xs font-medium uppercase text-gray-500">Reports Received</p>
                    <p class="mt-1 text-sm text-gray-900">{{ $user->reports_received_count }}</p>
                </div>

                <div>
                    <p class="text-xs font-medium uppercase text-gray-500">Reports Filed</p>
                    <p class="mt-1 text-sm text-gray-900">{{ $user->reports_filed_count }}</p>
                </div>
            </div>

            <div class="mt-5 border-t border-gray-100 pt-5">
                <p class="text-xs font-medium uppercase text-gray-500">Bio</p>
                <p class="mt-2 whitespace-pre-line text-sm text-gray-700">
                    {{ $user->bio ?: 'No bio provided.' }}
                </p>
            </div>
        </div>

        {{-- Account Moderation --}}
        @if (! $user->isAdmin() && (int) $user->id !== (int) auth()->id())
            <div class="rounded-lg border border-gray-200 bg-white p-6">
                <h2 class="text-lg font-semibold text-gray-900">Account Moderation</h2>
                <p class="mt-1 text-sm text-gray-500">
                    Suspend or reactivate this user's account.
                </p>

                @if ($user->isSuspended())
                    <form method="POST"
                        action="{{ route('admin.users.reactivate', $user) }}"
                        class="mt-5 space-y-3">
                        @csrf

                        <div>
                            <label for="reactivate-reason"
                                class="mb-1 block text-sm font-medium text-gray-700">
                                Reactivation reason
                            </label>

                            <textarea
                                id="reactivate-reason"
                                name="reason"
                                rows="3"
                                required
                                minlength="5"
                                maxlength="500"
                                class="w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                                placeholder="Explain why this account is being reactivated..."
                            >{{ old('reason') }}</textarea>
                        </div>

                        <button type="submit"
                            onclick="return confirm('Are you sure you want to reactivate this account?')"
                            class="rounded-lg bg-green-600 px-5 py-2.5 text-sm font-medium text-white hover:bg-green-700">
                            Reactivate Account
                        </button>
                    </form>

                @elseif ($user->status === 'active')
                    <form method="POST"
                        action="{{ route('admin.users.suspend', $user) }}"
                        class="mt-5 space-y-3">
                        @csrf

                        <div>
                            <label for="suspend-reason"
                                class="mb-1 block text-sm font-medium text-gray-700">
                                Suspension reason
                            </label>

                            <textarea
                                id="suspend-reason"
                                name="reason"
                                rows="3"
                                required
                                minlength="5"
                                maxlength="500"
                                class="w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                                placeholder="Explain why this account is being suspended..."
                            >{{ old('reason') }}</textarea>
                        </div>

                        <div>
                            <label for="report_id"
                                class="mb-1 block text-sm font-medium text-gray-700">
                                Related report (optional)
                            </label>

                            <select
                                name="report_id"
                                id="report_id"
                                class="w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                <option value="">No specific report</option>

                                @foreach ($openReports as $report)
                                    <option value="{{ $report->id }}"
                                        @selected(old('report_id') == $report->id)>
                                        Report #{{ $report->id }} - {{ $report->reasonLabel() }}
                                    </option>
                                @endforeach
                            </select>

                            @if ($openReports->isEmpty())
                                <p class="mt-1 text-xs text-gray-500">
                                    This user has no open reports.
                                </p>
                            @endif
                        </div>

                        <button type="submit"
                            onclick="return confirm('Are you sure you want to suspend this account?')"
                            class="rounded-lg bg-red-600 px-5 py-2.5 text-sm font-medium text-white hover:bg-red-700">
                            Suspend Account
                        </button>
                    </form>

                @else
                    <p class="mt-4 text-sm text-gray-500">
                        This account is deactivated. It cannot be moderated through these actions.
                    </p>
                @endif
            </div>
        @endif

        {{-- Reports Received --}}
        <div class="rounded-lg border border-gray-200 bg-white p-6">
            <h2 class="text-lg font-semibold text-gray-900">Reports Received</h2>

            <div class="mt-4 space-y-4">
                @forelse ($reports as $report)
                    <div class="rounded-lg border border-gray-200 p-4">
                        <div class="flex flex-wrap justify-between gap-2">
                            <p class="font-medium text-gray-900">
                                Report #{{ $report->id }} - {{ $report->reasonLabel() }}
                            </p>

                            <span class="text-sm text-gray-500">
                                {{ $report->statusLabel() }}
                            </span>
                        </div>

                        <p class="mt-2 text-sm text-gray-600">
                            Reporter: {{ $report->reporter?->name ?? 'Deleted user' }}
                        </p>

                        <p class="mt-2 whitespace-pre-line text-sm text-gray-700">
                            {{ $report->details ?: 'No additional details provided.' }}
                        </p>

                        <p class="mt-2 text-xs text-gray-400">
                            {{ $report->created_at->format('d M Y, h:i A') }}
                        </p>

                        <a href="{{ route('admin.user-reports.show', $report) }}"
                            class="mt-3 inline-block text-sm font-medium text-indigo-600 hover:text-indigo-800">
                            View Report
                        </a>
                    </div>
                @empty
                    <p class="text-sm text-gray-500">No reports received.</p>
                @endforelse
            </div>
        </div>

        {{-- Moderation History --}}
        <div class="rounded-lg border border-gray-200 bg-white p-6">
            <h2 class="text-lg font-semibold text-gray-900">Moderation History</h2>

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
                        No moderation actions recorded for this user.
                    </p>
                @endforelse
            </div>
        </div>

    </div>
</x-admin-layout>
