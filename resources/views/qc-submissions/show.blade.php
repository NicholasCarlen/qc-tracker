@extends('layouts.app')

@section('title', $sub->title)

@section('content')
    <a href="{{ route('qc-submissions.index') }}" class="text-sm text-gray-600 hover:underline">&larr; Back to submissions</a>

    <div class="mt-4 bg-white border border-gray-200 rounded-lg p-6">
        <div class="flex items-start justify-between gap-4">
            <div>
                <h1 class="text-2xl font-semibold">{{ $sub->title }}</h1>
                <p class="text-sm text-gray-500 mt-1">by {{ $sub->user->name }} &middot; {{ $sub->division }}</p>
            </div>
            @include('qc-submissions._status', ['status' => $sub->status])
        </div>

        <dl class="grid grid-cols-2 gap-4 mt-6 text-sm">
            <div>
                <dt class="text-gray-500">Deadline</dt>
                <dd>{{ $sub->deadline->format('d M Y') }}</dd>
            </div>
            <div>
                <dt class="text-gray-500">Revision</dt>
                <dd>{{ $sub->revision_number }}</dd>
            </div>
            <div>
                <dt class="text-gray-500">Asset URL</dt>
                <dd>
                    @if ($sub->asset_url)
                        <a href="{{ $sub->asset_url }}" target="_blank" rel="noopener" class="underline break-all">{{ $sub->asset_url }}</a>
                    @else
                        -
                    @endif
                </dd>
            </div>
            <div>
                <dt class="text-gray-500">Attachment</dt>
                <dd>
                    @if ($sub->attachment_path)
                        <a href="{{ route('qc-submissions.download', $sub) }}" class="underline">Download</a>
                    @else
                        -
                    @endif
                </dd>
            </div>
        </dl>

        @if ($sub->notes)
            <div class="mt-6 text-sm">
                <p class="text-gray-500">Notes</p>
                <p class="whitespace-pre-line">{{ $sub->notes }}</p>
            </div>
        @endif
    </div>

    @php
        $lastFeedback = $sub->logs->whereNotNull('feedback')->last();
    @endphp

    @if ($sub->status->value === 'needs_revision' && $lastFeedback)
        <div class="mt-6 rounded-lg border border-amber-200 bg-amber-50 p-4 text-sm">
            <p class="font-medium text-amber-900">Reviewer feedback</p>
            <p class="mt-1 whitespace-pre-line text-amber-900">{{ $lastFeedback->feedback }}</p>
        </div>
    @endif

    @can('submit', $sub)
        @if (in_array($sub->status->value, ['draft', 'needs_revision']))
            <form method="POST" action="{{ route('qc-submissions.submit', $sub) }}" class="mt-6">
                @csrf
                <button type="submit" class="rounded bg-blue-600 text-white px-4 py-2 hover:bg-blue-500">
                    Submit for QC
                </button>
            </form>
        @endif
    @endcan

    @can('review', $sub)
        @if ($sub->status->value === 'in_qc')
            <div class="mt-6 bg-white border border-gray-200 rounded-lg p-6">
                <h2 class="text-lg font-semibold mb-4">Review</h2>

                <form method="POST" action="{{ route('qc-submissions.revision', $sub) }}" class="space-y-3">
                    @csrf
                    <label for="feedback" class="block text-sm font-medium">Feedback</label>
                    <textarea id="feedback" name="feedback" rows="3"
                        class="w-full rounded border border-gray-300 px-3 py-2">{{ old('feedback') }}</textarea>
                    @error('feedback')
                        <p class="text-sm text-red-600">{{ $message }}</p>
                    @enderror
                    <button type="submit" class="rounded bg-amber-500 text-white px-4 py-2 hover:bg-amber-400">
                        Request revision
                    </button>
                </form>

                <form method="POST" action="{{ route('qc-submissions.approve', $sub) }}" class="mt-4">
                    @csrf
                    <button type="submit" class="rounded bg-green-600 text-white px-4 py-2 hover:bg-green-500">
                        Approve
                    </button>
                </form>
            </div>
        @endif
    @endcan

    <div class="mt-6 bg-white border border-gray-200 rounded-lg p-6">
        <h2 class="text-lg font-semibold mb-4">History</h2>

        @if ($sub->logs->isEmpty())
            <p class="text-sm text-gray-500">No changes yet.</p>
        @else
            <ul class="space-y-3 text-sm">
                @foreach ($sub->logs as $log)
                    <li class="border-l-2 border-gray-200 pl-3">
                        <p>
                            <span class="font-medium">{{ $log->user->name }}</span>
                            changed status from
                            <span class="font-medium">{{ str_replace('_', ' ', $log->from_status) }}</span>
                            to
                            <span class="font-medium">{{ str_replace('_', ' ', $log->to_status) }}</span>
                            (revision {{ $log->revision_number }})
                        </p>
                        @if ($log->feedback)
                            <p class="text-gray-600 mt-1">"{{ $log->feedback }}"</p>
                        @endif
                        <p class="text-gray-400 text-xs mt-1">{{ $log->created_at->format('d M Y H:i') }}</p>
                    </li>
                @endforeach
            </ul>
        @endif
    </div>
@endsection
