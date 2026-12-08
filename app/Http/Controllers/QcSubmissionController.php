<?php

namespace App\Http\Controllers;

use App\Enums\QcStatus;
use App\Http\Requests\ReviewQcSubmissionRequest;
use App\Http\Requests\StoreQcSubmissionRequest;
use App\Models\QcSubmission;
use App\Services\QcWorkflowService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;

class QcSubmissionController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        if ($user->role === 'reviewer') {
            $subs = QcSubmission::with('user')
                ->where('status', '!=', QcStatus::Draft)
                ->orderBy('deadline')
                ->get();
        } else {
            $subs = QcSubmission::where('user_id', $user->id)
                ->latest()
                ->get();
        }

        return view('qc-submissions.index', ['subs' => $subs]);
    }

    public function create()
    {
        return view('qc-submissions.create');
    }

    public function store(StoreQcSubmissionRequest $request)
    {
        $data = $request->safe()->except('attachment');
        $data['user_id'] = $request->user()->id;

        if ($request->hasFile('attachment')) {
            $data['attachment_path'] = $request->file('attachment')->store('attachments');
        }

        $sub = QcSubmission::create($data);

        return redirect()->route('qc-submissions.show', $sub)->with('status', 'Submission created.');
    }

    public function show(QcSubmission $submission)
    {
        Gate::authorize('view', $submission);

        $submission->load('user', 'logs.user');

        return view('qc-submissions.show', ['sub' => $submission]);
    }

    public function download(QcSubmission $submission)
    {
        Gate::authorize('view', $submission);

        if (! $submission->attachment_path) {
            abort(404);
        }

        return Storage::download($submission->attachment_path);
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
