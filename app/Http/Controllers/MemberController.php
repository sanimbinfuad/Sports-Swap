<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\UserReport;
use Illuminate\Http\Request;

class MemberController extends Controller
{
    public function index(Request $request)
    {
        $me = $request->user();

        $members = User::activeMembers()
            ->where('id', '!=', $me->id)
            ->notBlockedWith($me)
            ->when($request->query('q'), function ($query, $term) {
                $query->where(function ($inner) use ($term) {
                    $inner->where('name', 'like', "%{$term}%")
                        ->orWhere('city', 'like', "%{$term}%");
                });
            })
            ->orderBy('name')
            ->paginate(12)
            ->withQueryString();

        return view('members.index', compact('members'));
    }

    public function show(Request $request, User $user)
    {
        $me = $request->user();

        if ($user->id === $me->id) {
            return redirect()->route('profile.edit');
        }

        abort_unless($user->isActive() && ! $user->isAdmin(), 404);
        abort_if($user->hasBlocked($me), 404);

        return view('members.show', [
            'member' => $user,
            'iBlockedThem' => $me->hasBlocked($user),
            'hasOpenReport' => UserReport::open()
                ->where('reporter_id', $me->id)
                ->where('reported_user_id', $user->id)
                ->exists(),
        ]);
    }
}

