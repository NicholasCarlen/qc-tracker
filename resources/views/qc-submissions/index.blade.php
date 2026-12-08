@extends('layouts.app')

@section('title', 'Submissions')

@section('content')
    <div class="flex items-center justify-between mb-6">
        <h1 class="text-2xl font-semibold">
            @if (auth()->user()->role === 'reviewer')
                Submissions to review
            @else
                My submissions
            @endif
        </h1>
        <a href="{{ route('qc-submissions.create') }}" class="rounded bg-gray-900 text-white px-4 py-2 text-sm hover:bg-gray-700">
            New submission
        </a>
    </div>

    @if ($subs->isEmpty())
        <p class="text-gray-500">No submissions yet.</p>
    @else
        <div class="bg-white border border-gray-200 rounded-lg overflow-hidden">
            <table class="w-full text-sm">
                <thead class="bg-gray-50 text-left text-gray-600">
                    <tr>
                        <th class="px-4 py-3">Title</th>
                        <th class="px-4 py-3">Division</th>
                        @if (auth()->user()->role === 'reviewer')
                            <th class="px-4 py-3">Owner</th>
                        @endif
                        <th class="px-4 py-3">Deadline</th>
                        <th class="px-4 py-3">Revision</th>
                        <th class="px-4 py-3">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @foreach ($subs as $sub)
                        <tr class="hover:bg-gray-50">
                            <td class="px-4 py-3">
                                <a href="{{ route('qc-submissions.show', $sub) }}" class="font-medium hover:underline">{{ $sub->title }}</a>
                            </td>
                            <td class="px-4 py-3">{{ $sub->division }}</td>
                            @if (auth()->user()->role === 'reviewer')
                                <td class="px-4 py-3">{{ $sub->user->name }}</td>
                            @endif
                            <td class="px-4 py-3">{{ $sub->deadline->format('d M Y') }}</td>
                            <td class="px-4 py-3">{{ $sub->revision_number }}</td>
                            <td class="px-4 py-3">@include('qc-submissions._status', ['status' => $sub->status])</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
@endsection
