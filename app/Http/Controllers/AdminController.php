<?php

namespace App\Http\Controllers;

use App\Enums\QcStatus;
use App\Http\Requests\UpdateQcStatusRequest;
use App\Models\QcSubmission;
use App\Services\QcWorkflowService;
use Illuminate\Support\Facades\Gate;

class AdminController extends Controller
{
    public function index()
    {
        Gate::authorize('reviewAny', QcSubmission::class);

        $waiting = QcSubmission::with('user')
            ->where('status', QcStatus::InQc)
            ->orderBy('deadline')
            ->get();

        $reviewed = QcSubmission::with('user')
            ->whereIn('status', [QcStatus::NeedsRevision, QcStatus::Approved])
            ->latest('updated_at')
            ->take(10)
            ->get();

        return view('admin.index', [
            'waiting' => $waiting,
            'reviewed' => $reviewed,
            'revisionCount' => QcSubmission::where('status', QcStatus::NeedsRevision)->count(),
            'approvedCount' => QcSubmission::where('status', QcStatus::Approved)->count(),
        ]);
    }

    public function show(QcSubmission $submission)
    {
        Gate::authorize('review', $submission);

        $submission->load('user', 'logs.user');

        return view('admin.show', [
            'sub' => $submission,
            'statuses' => QcStatus::cases(),
        ]);
    }

    public function updateStatus(UpdateQcStatusRequest $request, QcSubmission $submission, QcWorkflowService $service)
    {
        Gate::authorize('review', $submission);

        $service->changeStatus(
            $submission,
            $request->user(),
            $request->enum('status', QcStatus::class),
            $request->input('feedback')
        );

        return back()->with('status', 'Status updated.');
    }
}
