<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\ModerationReasonRequest;
use App\Models\ModerationAction;
use App\Models\User;
use App\Models\UserReport;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class UserModerationController extends Controller
{
    public function index(Request $request)
    {
        $query = User::query()
            ->withCount('reportsReceived');

        // Search by name, email or city.
        if ($request->filled('q')) {
            $search = $request->string('q')->trim()->toString();

            $query->where(function (Builder $builder) use ($search) {
                $builder->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('city', 'like', "%{$search}%");
            });
        }

        // Only allow known account statuses.
        if ($request->filled('status')) {
            $status = $request->input('status');

            if (in_array($status, ['active', 'suspended', 'deactivated'], true)) {
                $query->where('status', $status);
            }
        }

        $users = $query
            ->orderBy('name')
            ->paginate(15)
            ->withQueryString();

        return view('admin.users.index', compact('users'));
    }

    public function show(User $user)
    {
        $user->loadCount([
            'reportsReceived',
            'reportsFiled',
        ]);

        // Latest 10 reports for the user details page.
        $reports = $user->reportsReceived()
            ->with('reporter')
            ->latest()
            ->take(10)
            ->get();

        // All active reports for the suspension dropdown.
        $openReports = $user->reportsReceived()
            ->whereIn('status', ['open', 'under_review'])
            ->with('reporter')
            ->latest()
            ->get();

        $history = $user->moderationHistory()
            ->with(['admin', 'report'])
            ->latest()
            ->take(20)
            ->get();

        return view('admin.users.show', compact(
            'user',
            'reports',
            'openReports',
            'history'
        ));
    }

    public function suspend(
        ModerationReasonRequest $request,
        User $user
    ) {
        $admin = $request->user();
        $reason = $request->validated()['reason'];
        $reportId = $request->validated()['report_id'] ?? null;

        DB::transaction(function () use (
            $user,
            $admin,
            $reason,
            $reportId
        ) {
            // Lock the account to prevent simultaneous moderation.
            $target = User::query()
                ->lockForUpdate()
                ->findOrFail($user->id);

            if (! $target->canBeSuspendedBy($admin)) {
                throw ValidationException::withMessages([
                    'user' => 'This account cannot be suspended.',
                ]);
            }

            $report = null;

            if ($reportId !== null) {
                $report = UserReport::query()
                    ->whereKey($reportId)
                    ->where('reported_user_id', $target->id)
                    ->lockForUpdate()
                    ->first();

                if (! $report) {
                    throw ValidationException::withMessages([
                        'report_id' => 'The selected report does not belong to this user.',
                    ]);
                }

                if ($report->isClosed()) {
                    throw ValidationException::withMessages([
                        'report_id' => 'This report has already been closed.',
                    ]);
                }
            }

            $target->suspend();

            // Resolve the associated report when suspension
            // originates from an active report.
            if ($report) {
                $report->update([
                    'status' => 'resolved',
                    'reviewed_by' => $admin->id,
                    'resolved_at' => now(),
                    'admin_note' => trim(
                        ($report->admin_note ? $report->admin_note . "\n\n" : '')
                        . 'Account suspended: ' . $reason
                    ),
                ]);
            }

            ModerationAction::create([
                'admin_id' => $admin->id,
                'user_id' => $target->id,
                'report_id' => $report?->id,
                'action' => 'suspended',
                'reason' => $reason,
            ]);
        });

        return back()->with(
            'status',
            'User account suspended successfully.'
        );
    }

    public function reactivate(
        ModerationReasonRequest $request,
        User $user
    ) {
        $admin = $request->user();
        $reason = $request->validated()['reason'];

        DB::transaction(function () use ($user, $admin, $reason) {
            $target = User::query()
                ->lockForUpdate()
                ->findOrFail($user->id);

            if (
                (int) $target->id === (int) $admin->id
                || $target->isAdmin()
                || ! $target->isSuspended()
            ) {
                throw ValidationException::withMessages([
                    'user' => 'This account cannot be reactivated.',
                ]);
            }

            $target->reactivate();

            ModerationAction::create([
                'admin_id' => $admin->id,
                'user_id' => $target->id,
                'report_id' => null,
                'action' => 'reactivated',
                'reason' => $reason,
            ]);
        });

        return back()->with(
            'status',
            'User account reactivated successfully.'
        );
    }
}
