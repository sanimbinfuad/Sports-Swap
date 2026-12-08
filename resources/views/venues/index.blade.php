<x-app-layout>
    <x-slot name="header"><h2 class="font-semibold text-xl text-gray-800 leading-tight">Sports Venues</h2></x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            @if (session('status')) <div class="mb-4 rounded bg-green-100 p-3 text-green-800">{{ session('status') }}</div> @endif
            <div class="rounded-lg bg-indigo-50 p-6 mb-6">
                <h1 class="text-2xl font-bold mb-2">Find a place to play.</h1>
                <p class="text-gray-600 mb-4">Search venues by location or sport and plan where your swap sessions will happen.</p>
                <form method="GET" action="{{ route('venues.index') }}" class="flex flex-wrap gap-3">
                    <input class="rounded border-gray-300 flex-1 min-w-56" type="text" name="q" value="{{ $q }}" placeholder="Name, city or address">
                    <select class="rounded border-gray-300" name="sport">
                        <option value="">All sports</option>
                        @foreach ($sports as $sport)<option value="{{ $sport->id }}" @selected($sportId == (string) $sport->id)>{{ $sport->name }}</option>@endforeach
                    </select>
                    <select class="rounded border-gray-300" name="sort">
                        <option value="name" @selected($sort === 'name')>Sort by name</option>
                        <option value="city" @selected($sort === 'city')>Sort by city</option>
                        <option value="newest" @selected($sort === 'newest')>Newest first</option>
                    </select>
                    <button class="rounded bg-indigo-600 px-4 py-2 text-white" type="submit">Search</button>
                    <a class="rounded border px-4 py-2" href="{{ route('venues.index') }}">Clear</a>
                </form>
            </div>

            <div class="flex items-center justify-between mb-4">
                <h3 class="font-semibold text-lg">{{ $venues->total() }} venue(s) found</h3>
                @if (auth()->check() && auth()->user()->isAdmin())
                    <a class="rounded bg-indigo-600 px-4 py-2 text-white" href="{{ route('admin.venues.create') }}">Add venue</a>
                @endif
            </div>

            @if ($venues->count())
                <div class="grid gap-5 md:grid-cols-2 lg:grid-cols-3">
                    @foreach ($venues as $venue)
                        <article class="rounded-lg border bg-white p-5 shadow-sm">
                            <h4 class="text-lg font-semibold"><a class="text-gray-900 hover:text-indigo-600" href="{{ route('venues.show', $venue) }}">{{ $venue->name }}</a></h4>
                            <p class="text-gray-500">{{ $venue->city }}@if($venue->address), {{ $venue->address }}@endif</p>
                            <div class="my-3 flex flex-wrap gap-2">
                                @foreach ($venue->sports as $sport)<span class="rounded-full bg-indigo-50 px-3 py-1 text-sm text-indigo-700">{{ $sport->name }}</span>@endforeach
                            </div>
                            <a class="text-indigo-600" href="{{ route('venues.show', $venue) }}">View details →</a>
                        </article>
                    @endforeach
                </div>
                <div class="mt-6">{{ $venues->links() }}</div>
            @else
                <p class="rounded bg-white p-8 text-center text-gray-500">No venues match your search. Try another city or clear the sport filter.</p>
            @endif
        </div>
    </div>
</x-app-layout>
