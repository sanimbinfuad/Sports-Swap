<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ModerationAction;
use Illuminate\Http\Request;

class ModerationLogController extends Controller
{
    public function index(Request $request)
    {
        $query = ModerationAction::query()
            ->with(['admin', 'user', 'report']);

        // Filter by moderation action.
        if ($request->filled('action')) {
            $action = $request->input('action');

            $allowedActions = [
                'suspended',
                'reactivated',
                'report_under_review',
                'report_resolved',
                'report_dismissed',
            ];

            if (in_array($action, $allowedActions, true)) {
                $query->where('action', $action);
            }
        }

        // Filter by admin.
        if ($request->filled('admin_id') && is_numeric($request->input('admin_id'))) {
            $query->where('admin_id', $request->input('admin_id'));
        }

        // Filter by affected user.
        if ($request->filled('user_id') && is_numeric($request->input('user_id'))) {
            $query->where('user_id', $request->input('user_id'));
        }

        $actions = $query
            ->orderByDesc('id')
            ->paginate(20)
            ->withQueryString();

        return view('admin.moderation-log.index', compact('actions'));
    }
}
