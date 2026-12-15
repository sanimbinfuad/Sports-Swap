<x-admin-layout title="Manage Users">
    <div class="space-y-6">

        {{-- Page Header --}}
        <div>
            <h1 class="text-2xl font-bold text-gray-900">
                Manage Users
            </h1>
            <p class="mt-1 text-sm text-gray-600">
                Search, review, and manage registered user accounts.
            </p>
        </div>

        <x-flash-messages />

        {{-- Filters --}}
        <div class="rounded-lg border border-gray-200 bg-white p-5">
            <form method="GET"
                action="{{ route('admin.users.index') }}"
                class="grid gap-4 md:grid-cols-3">

                <div class="md:col-span-2">
                    <label for="q"
                        class="mb-1 block text-sm font-medium text-gray-700">
                        Search Users
                    </label>

                    <input
                        type="text"
                        name="q"
                        id="q"
                        value="{{ request('q') }}"
                        placeholder="Search by name, email, or city..."
                        class="w-full rounded-lg border-gray-300 shadow-sm"
                    >
                </div>

                <div>
                    <label for="status"
                        class="mb-1 block text-sm font-medium text-gray-700">
                        Account Status
                    </label>

                    <select name="status" id="status"
                        class="w-full rounded-lg border-gray-300 shadow-sm">

                        <option value="">All Statuses</option>

                        <option value="active"
                            @selected(request('status') === 'active')>
                            Active
                        </option>

                        <option value="suspended"
                            @selected(request('status') === 'suspended')>
                            Suspended
                        </option>

                        <option value="deactivated"
                            @selected(request('status') === 'deactivated')>
                            Deactivated
                        </option>
                    </select>
                </div>

                <div class="flex gap-2 md:col-span-3">
                    <button type="submit"
                        class="rounded-lg bg-indigo-600 px-5 py-2.5 text-sm font-medium text-white hover:bg-indigo-700">
                        Search
                    </button>

                    <a href="{{ route('admin.users.index') }}"
                        class="rounded-lg border border-gray-300 px-5 py-2.5 text-sm font-medium text-gray-700 hover:bg-gray-50">
                        Reset
                    </a>
                </div>
            </form>
        </div>

        {{-- Users Table --}}
        <div class="overflow-hidden rounded-lg border border-gray-200 bg-white">
            <div class="overflow-x-auto">

                <table class="min-w-full divide-y divide-gray-200">

                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-semibold uppercase text-gray-500">
                                User
                            </th>

                            <th class="px-6 py-3 text-left text-xs font-semibold uppercase text-gray-500">
                                City
                            </th>

                            <th class="px-6 py-3 text-left text-xs font-semibold uppercase text-gray-500">
                                Role
                            </th>

                            <th class="px-6 py-3 text-left text-xs font-semibold uppercase text-gray-500">
                                Status
                            </th>

                            <th class="px-6 py-3 text-center text-xs font-semibold uppercase text-gray-500">
                                Reports
                            </th>

                            <th class="px-6 py-3 text-right text-xs font-semibold uppercase text-gray-500">
                                Action
                            </th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-gray-200 bg-white">

                        @forelse ($users as $user)
                            <tr class="hover:bg-gray-50">

                                <td class="px-6 py-4">
                                    <p class="font-medium text-gray-900">
                                        {{ $user->name }}
                                    </p>

                                    <p class="mt-1 text-sm text-gray-500">
                                        {{ $user->email }}
                                    </p>

                                    <p class="mt-1 text-xs text-gray-400">
                                        ID: #{{ $user->id }}
                                    </p>
                                </td>

                                <td class="px-6 py-4 text-sm text-gray-700">
                                    {{ $user->city ?: 'Not provided' }}
                                </td>

                                <td class="px-6 py-4">
                                    <span class="rounded-full bg-gray-100 px-3 py-1 text-xs font-medium text-gray-700">
                                        {{ ucfirst($user->role) }}
                                    </span>
                                </td>

                                <td class="px-6 py-4">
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
                                </td>

                                <td class="px-6 py-4 text-center text-sm font-medium text-gray-700">
                                    {{ $user->reports_received_count }}
                                </td>

                                <td class="whitespace-nowrap px-6 py-4 text-right">
                                    <a href="{{ route('admin.users.show', $user) }}"
                                        class="text-sm font-medium text-indigo-600 hover:text-indigo-900">
                                        View Details
                                    </a>
                                </td>

                            </tr>

                        @empty
                            <tr>
                                <td colspan="6"
                                    class="px-6 py-10 text-center text-sm text-gray-500">
                                    No users found matching your search.
                                </td>
                            </tr>
                        @endforelse

                    </tbody>
                </table>
            </div>

            {{-- Pagination --}}
            @if ($users->hasPages())
                <div class="border-t border-gray-200 px-6 py-4">
                    {{ $users->links() }}
                </div>
            @endif
        </div>

        <p class="text-sm text-gray-500">
            Showing {{ $users->firstItem() ?? 0 }}-{{ $users->lastItem() ?? 0 }}
            of {{ $users->total() }} users.
        </p>

    </div>
</x-admin-layout>
