<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UpdateReportStatusRequest;
use App\Models\ModerationAction;
use App\Models\UserReport;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class UserReportController extends Controller
{
    public function index(Request $request)
    {
        $query = UserReport::query()
            ->with(['reporter', 'reportedUser']);

        // Filter by report status.
        if ($request->filled('status')) {
            $status = $request->input('status');

            if (in_array(
                $status,
                ['open', 'under_review', 'resolved', 'dismissed'],
                true
            )) {
                $query->where('status', $status);
            }
        }

        // Filter by report reason.
        if ($request->filled('reason')) {
            $reason = $request->input('reason');

            if (array_key_exists($reason, UserReport::REASONS)) {
                $query->where('reason', $reason);
            }
        }

        $reports = $query
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('admin.user-reports.index', compact('reports'));
    }

    public function show(UserReport $report)
    {
        $report->load([
            'reporter',
            'reportedUser',
            'reviewer',
        ]);

        $history = ModerationAction::query()
            ->where('report_id', $report->id)
            ->with(['admin', 'user'])
            ->latest()
            ->get();

        return view('admin.user-reports.show', compact(
            'report',
            'history'
        ));
    }

    public function update(
        UpdateReportStatusRequest $request,
        UserReport $report
    ) {
        $admin = $request->user();
        $validated = $request->validated();

        DB::transaction(function () use (
            $report,
            $admin,
            $validated
        ) {
            // Lock the report before changing its status.
            $lockedReport = UserReport::query()
                ->lockForUpdate()
                ->findOrFail($report->id);

            // Closed reports cannot be modified again.
            if ($lockedReport->isClosed()) {
                throw ValidationException::withMessages([
                    'status' => 'This report has already been closed and cannot be changed.',
                ]);
            }

            $status = $validated['status'];
            $newNote = trim($validated['admin_note']);

            // Preserve previous administrative notes.
            $previousNote = trim($lockedReport->admin_note ?? '');

            $combinedNote = $previousNote !== ''
                ? $previousNote . "\n\n" . $newNote
                : $newNote;

            $lockedReport->update([
                'status' => $status,
                'admin_note' => $combinedNote,
                'reviewed_by' => $admin->id,
                'resolved_at' => in_array(
                    $status,
                    ['resolved', 'dismissed'],
                    true
                ) ? now() : null,
            ]);

            // Record every status change in the moderation log.
            ModerationAction::create([
                'admin_id' => $admin->id,
                'user_id' => $lockedReport->reported_user_id,
                'report_id' => $lockedReport->id,
                'action' => 'report_' . $status,
                'reason' => $newNote,
            ]);
        });

        return redirect()
            ->route('admin.user-reports.show', $report)
            ->with('status', 'Report status updated successfully.');
    }
}
