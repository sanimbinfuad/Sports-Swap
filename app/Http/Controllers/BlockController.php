<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class BlockController extends Controller
{
    public function index(Request $request)
    {
        $blockedUsers = $request->user()
            ->blockedUsers()
            ->orderBy('name')
            ->paginate(10);

        return view('blocks.index', compact('blockedUsers'));
    }

    public function store(Request $request, User $user)
    {
        $me = $request->user();

        if (! $user->canBeTargetedBy($me)) {
            return back()->with('error', 'You cannot block this account.');
        }

        $me->blockedUsers()->syncWithoutDetaching([$user->id]);

        return redirect()->route('blocks.index')
            ->with('status', $user->name.' has been blocked.');
    }

    public function destroy(Request $request, User $user)
    {
        $request->user()->blockedUsers()->detach($user->id);

        return back()->with('status', $user->name.' has been unblocked.');
    }
}
