<x-app-layout>
    <x-slot name="header"><h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ $heading }}</h2></x-slot>
    <div class="py-8"><div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8">
        <form method="POST" action="{{ $formAction }}" class="space-y-5 rounded-lg bg-white p-6 shadow-sm">
            @csrf @if($formMethod !== 'POST') @method($formMethod) @endif
            @foreach(['name' => 'Venue name *', 'city' => 'City *', 'address' => 'Address'] as $field => $label)
                <div><label class="block font-medium" for="{{ $field }}">{{ $label }}</label><input class="mt-1 w-full rounded border-gray-300" id="{{ $field }}" name="{{ $field }}" value="{{ old($field, $venue->$field) }}" @if(in_array($field,['name','city'])) required @endif>
                    @error($field)<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                </div>
            @endforeach
            <div><label class="block font-medium" for="facilities">Facilities (comma separated)</label><input class="mt-1 w-full rounded border-gray-300" id="facilities" name="facilities" value="{{ old('facilities', $venue->facilities) }}" placeholder="Parking, Showers, Changing rooms">@error('facilities')<p class="text-sm text-red-600">{{ $message }}</p>@enderror</div>
            <div><label class="block font-medium" for="description">Description</label><textarea class="mt-1 w-full rounded border-gray-300" id="description" name="description" rows="4">{{ old('description', $venue->description) }}</textarea>@error('description')<p class="text-sm text-red-600">{{ $message }}</p>@enderror</div>
            <fieldset class="rounded border p-4"><legend class="font-semibold">Supported sports *</legend>
                @foreach($sports as $sport)<label class="mr-4 inline-flex items-center gap-2 py-1"><input type="checkbox" name="sports[]" value="{{ $sport->id }}" @checked(in_array($sport->id, old('sports', $selectedSports)))> {{ $sport->name }}</label>@endforeach
                @error('sports')<p class="text-sm text-red-600">{{ $message }}</p>@enderror @error('sports.*')<p class="text-sm text-red-600">{{ $message }}</p>@enderror
            </fieldset>
            <div class="flex gap-3"><button class="rounded bg-indigo-600 px-4 py-2 text-white" type="submit">Save venue</button><a class="rounded border px-4 py-2" href="{{ route('venues.index') }}">Cancel</a></div>
        </form>
    </div></div>
</x-app-layout>
