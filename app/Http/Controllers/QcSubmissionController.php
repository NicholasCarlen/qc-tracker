<?php

namespace App\Http\Controllers;

use App\Http\Requests\ReviewQcSubmissionRequest;
use App\Http\Requests\StoreQcSubmissionRequest;
use App\Models\QcSubmission;
use App\Services\QcWorkflowService;
use Illuminate\Support\Facades\Gate;

class QcSubmissionController extends Controller
{
    public function store(StoreQcSubmissionRequest $request)
    {
        $data = $request->safe()->except('attachment');
        $data['user_id'] = $request->user()->id;

        if ($request->hasFile('attachment')) {
            $data['attachment_path'] = $request->file('attachment')->store('attachments');
        }

        QcSubmission::create($data);

        return back()->with('status', 'Submission created.');
    }

    public function submit(QcSubmission $submission, QcWorkflowService $service)
    {
        Gate::authorize('submit', $submission);

        $service->submit($submission, request()->user());

        return back()->with('status', 'Submitted for QC.');
    }

    public function requestRevision(ReviewQcSubmissionRequest $request, QcSubmission $submission, QcWorkflowService $service)
    {
        Gate::authorize('review', $submission);

        $service->requestRevision($submission, $request->user(), $request->input('feedback'));

        return back()->with('status', 'Revision requested.');
    }

    public function approve(ReviewQcSubmissionRequest $request, QcSubmission $submission, QcWorkflowService $service)
    {
        Gate::authorize('review', $submission);

        $service->approve($submission, $request->user());

        return back()->with('status', 'Submission approved.');
    }
}
