@extends('layouts.app')

@section('title', 'Admin')

@section('content')
    <h1 class="text-2xl font-semibold">Admin</h1>
    <p class="text-sm text-gray-500 mt-1">Review submitted work, download files, and approve or reject.</p>

    @if ($errors->any())
        <div class="mt-6 rounded border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800">
            {{ $errors->first() }}
        </div>
    @endif

    <div class="mt-6 grid gap-4 sm:grid-cols-3">
        <div class="rounded-lg border border-gray-200 bg-white p-5">
            <p class="text-sm text-gray-500">Waiting for review</p>
            <p class="mt-1 text-3xl font-semibold">{{ $waiting->count() }}</p>
        </div>
        <div class="rounded-lg border border-gray-200 bg-white p-5">
            <p class="text-sm text-gray-500">Needs revision</p>
            <p class="mt-1 text-3xl font-semibold">{{ $revisionCount }}</p>
        </div>
        <div class="rounded-lg border border-gray-200 bg-white p-5">
            <p class="text-sm text-gray-500">Approved</p>
            <p class="mt-1 text-3xl font-semibold">{{ $approvedCount }}</p>
        </div>
    </div>

    <h2 class="mt-10 text-lg font-semibold">Waiting for review</h2>

    @if ($waiting->isEmpty())
        <p class="mt-3 text-sm text-gray-500">Nothing to review right now.</p>
    @else
        <div class="mt-3 space-y-4">
            @foreach ($waiting as $sub)
                <div class="rounded-lg border border-gray-200 bg-white p-5">
                    <div class="flex flex-wrap items-start justify-between gap-4">
                        <div>
                            <a href="{{ route('admin.show', $sub) }}" class="font-semibold hover:underline">{{ $sub->title }}</a>
                            <p class="mt-1 text-sm text-gray-500">
                                Submitted by <span class="font-medium text-gray-700">{{ $sub->user->name }}</span>
                                &middot; {{ $sub->division }}
                                &middot; Revision {{ $sub->revision_number }}
                                &middot; Deadline {{ $sub->deadline->format('d M Y') }}
                            </p>
                        </div>

                        <div class="flex gap-3 text-sm">
                            @if ($sub->attachment_path)
                                <a href="{{ route('qc-submissions.download', $sub) }}" class="rounded border border-gray-300 px-3 py-1.5 hover:bg-gray-50">Download file</a>
                            @endif
                            @if ($sub->asset_url)
                                <a href="{{ $sub->asset_url }}" target="_blank" rel="noopener" class="rounded border border-gray-300 px-3 py-1.5 hover:bg-gray-50">Open link</a>
                            @endif
                        </div>
                    </div>

                    <div class="mt-4 flex flex-wrap items-start gap-3 border-t border-gray-100 pt-4">
                        <form method="POST" action="{{ route('qc-submissions.approve', $sub) }}">
                            @csrf
                            <button type="submit" class="rounded bg-green-600 px-4 py-2 text-sm text-white hover:bg-green-500">Approve</button>
                        </form>

                        <form method="POST" action="{{ route('qc-submissions.revision', $sub) }}" class="flex flex-1 gap-2">
                            @csrf
                            <input type="text" name="feedback" required placeholder="Reason for rejecting..."
                                class="flex-1 rounded border border-gray-300 px-3 py-2 text-sm">
                            <button type="submit" class="rounded bg-red-600 px-4 py-2 text-sm text-white hover:bg-red-500">Reject</button>
                        </form>
                    </div>
                </div>
            @endforeach
        </div>
    @endif

    <h2 class="mt-10 text-lg font-semibold">Recently reviewed</h2>

    @if ($reviewed->isEmpty())
        <p class="mt-3 text-sm text-gray-500">No reviewed submissions yet.</p>
    @else
        <div class="mt-3 overflow-hidden rounded-lg border border-gray-200 bg-white">
            <table class="w-full text-sm">
                <thead class="bg-gray-50 text-left text-gray-600">
                    <tr>
                        <th class="px-4 py-3">Title</th>
                        <th class="px-4 py-3">Submitted by</th>
                        <th class="px-4 py-3">Revision</th>
                        <th class="px-4 py-3">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @foreach ($reviewed as $sub)
                        <tr>
                            <td class="px-4 py-3">
                                <a href="{{ route('admin.show', $sub) }}" class="font-medium hover:underline">{{ $sub->title }}</a>
                            </td>
                            <td class="px-4 py-3">{{ $sub->user->name }}</td>
                            <td class="px-4 py-3">{{ $sub->revision_number }}</td>
                            <td class="px-4 py-3">@include('partials.status-badge', ['status' => $sub->status])</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
@endsection
