<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreReportRequest;
use App\Models\User;
use App\Models\UserReport;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $reports = $request->user()
            ->reportsFiled()
            ->with('reportedUser')
            ->latest()
            ->paginate(10);

        return view('reports.index', compact('reports'));
    }

    public function create(Request $request, User $user)
    {
        abort_unless($user->canBeTargetedBy($request->user()), 403, 'You cannot report this account.');

        return view('reports.create', ['member' => $user]);
    }

    public function store(StoreReportRequest $request, User $user)
    {
        $me = $request->user();

        abort_unless($user->canBeTargetedBy($me), 403, 'You cannot report this account.');

        $alreadyOpen = UserReport::open()
            ->where('reporter_id', $me->id)
            ->where('reported_user_id', $user->id)
            ->exists();

        if ($alreadyOpen) {
            return redirect()->route('reports.index')
                ->with('error', 'You already have an open report against this member. A moderator is reviewing it.');
        }

        UserReport::create([
            'reporter_id' => $me->id,
            'reported_user_id' => $user->id,
            'reason' => $request->validated('reason'),
            'details' => $request->validated('details'),
            'status' => 'open',
        ]);

        return redirect()->route('reports.index')
            ->with('status', 'Report submitted. A moderator will review it.');
    }
}
