<x-app-layout>
    <x-slot name="header"><h2 class="font-semibold text-xl text-gray-800 leading-tight">Venue Details</h2></x-slot>
    <div class="py-8"><div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        @if (session('status')) <div class="mb-4 rounded bg-green-100 p-3 text-green-800">{{ session('status') }}</div> @endif
        <a class="text-indigo-600" href="{{ route('venues.index') }}">← Back to venues</a>
        <section class="mt-4 rounded-lg bg-white p-6 shadow-sm">
            <h1 class="text-2xl font-bold">{{ $venue->name }}</h1>
            <p class="text-gray-500">{{ $venue->city }}@if($venue->address), {{ $venue->address }}@endif</p>
            @if($venue->description)<p class="mt-4">{{ $venue->description }}</p>@endif
            <h3 class="mt-6 font-semibold">Supported sports</h3>
            <div class="mt-2 flex flex-wrap gap-2">@forelse($venue->sports as $sport)<span class="rounded-full bg-indigo-50 px-3 py-1 text-sm text-indigo-700">{{ $sport->name }}</span>@empty<p class="text-gray-500">No sports listed.</p>@endforelse</div>
            <h3 class="mt-6 font-semibold">Facilities</h3>
            @if($venue->facility_list)<ul class="mt-2 list-disc pl-6">@foreach($venue->facility_list as $facility)<li>{{ $facility }}</li>@endforeach</ul>@else<p class="text-gray-500">No facilities listed.</p>@endif
            @if(auth()->check() && auth()->user()->isAdmin())
                <div class="mt-6 flex flex-wrap gap-3"><a class="rounded bg-indigo-600 px-4 py-2 text-white" href="{{ route('admin.venues.edit', $venue) }}">Edit venue</a>
                    <form method="POST" action="{{ route('admin.venues.destroy', $venue) }}" onsubmit="return confirm('Delete this venue?')">@csrf @method('DELETE')<button class="rounded bg-red-600 px-4 py-2 text-white">Delete venue</button></form>
                </div>
            @endif
        </section>
    </div></div>
</x-app-layout>
