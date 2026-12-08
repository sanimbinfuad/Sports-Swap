<?php

namespace App\Http\Controllers;

use App\Models\Sport;
use App\Models\Venue;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class VenueController extends Controller
{
    // Public venue discovery: search by venue/city/address, filter by sport, sort, paginate.
    public function index(Request $request)
    {
        $query = Venue::query()->with('sports');
        $term = trim((string) $request->query('q', ''));
        $sportId = $request->query('sport');
        $sort = $request->query('sort', 'name');

        if ($term !== '') {
            $query->where(function ($q) use ($term) {
                $q->where('name', 'like', "%{$term}%")
                  ->orWhere('city', 'like', "%{$term}%")
                  ->orWhere('address', 'like', "%{$term}%");
            });
        }

        if ($sportId !== null && $sportId !== '') {
            $query->whereHas('sports', fn ($q) => $q->where('sports.id', $sportId));
        }

        match ($sort) {
            'city' => $query->orderBy('city')->orderBy('name'),
            'newest' => $query->latest(),
            default => $query->orderBy('name'),
        };

        return view('venues.index', [
            'venues' => $query->paginate(12)->withQueryString(),
            'sports' => Sport::active()->orderBy('name')->get(),
            'q' => $term,
            'sportId' => (string) $sportId,
            'sort' => $sort,
        ]);
    }

    public function show(Venue $venue)
    {
        $venue->load('sports');
        return view('venues.show', compact('venue'));
    }

    // Admin-only methods are protected by the role:admin route middleware.
    public function create()
    {
        return view('venues.form', [
            'venue' => new Venue(),
            'sports' => Sport::active()->orderBy('name')->get(),
            'selectedSports' => [],
            'formAction' => route('admin.venues.store'),
            'formMethod' => 'POST',
            'heading' => 'Add a venue',
        ]);
    }

    public function store(Request $request)
    {
        $data = $this->validateVenue($request);
        $sportIds = $data['sports'];
        unset($data['sports']);

        $venue = DB::transaction(function () use ($data, $sportIds) {
            $venue = Venue::create($data);
            $venue->sports()->sync($sportIds);
            return $venue;
        });

        return redirect()->route('venues.show', $venue)->with('status', 'Venue added.');
    }

    public function edit(Venue $venue)
    {
        $venue->load('sports');
        return view('venues.form', [
            'venue' => $venue,
            'sports' => Sport::active()->orderBy('name')->get(),
            'selectedSports' => $venue->sports->pluck('id')->all(),
            'formAction' => route('admin.venues.update', $venue),
            'formMethod' => 'PATCH',
            'heading' => 'Edit venue',
        ]);
    }

    public function update(Request $request, Venue $venue)
    {
        $data = $this->validateVenue($request);
        $sportIds = $data['sports'];
        unset($data['sports']);

        DB::transaction(function () use ($venue, $data, $sportIds) {
            $venue->update($data);
            $venue->sports()->sync($sportIds);
        });

        return redirect()->route('venues.show', $venue)->with('status', 'Venue updated.');
    }

    public function destroy(Venue $venue)
    {
        $venue->delete(); // venue_sports rows cascade from the migration's FK
        return redirect()->route('venues.index')->with('status', 'Venue deleted.');
    }

    private function validateVenue(Request $request): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'city' => ['required', 'string', 'max:255'],
            'address' => ['nullable', 'string', 'max:255'],
            'facilities' => ['nullable', 'string', 'max:5000'],
            'description' => ['nullable', 'string', 'max:10000'],
            'sports' => ['required', 'array', 'min:1'],
            'sports.*' => ['required', 'integer', Rule::exists('sports', 'id')->where('is_active', true)],
        ], [
            'sports.required' => 'Select at least one supported sport.',
            'sports.min' => 'Select at least one supported sport.',
            'sports.*.exists' => 'Choose only sports currently active in the catalogue.',
        ]);
    }
}
