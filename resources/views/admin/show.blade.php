@extends('layouts.app')

@section('title', $sub->title)

@section('content')
    <a href="{{ route('admin.index') }}" class="text-sm text-gray-600 hover:underline">&larr; Back to admin</a>

    <div class="mt-4 bg-white border border-gray-200 rounded-lg p-6">
        <div class="flex items-start justify-between gap-4">
            <div>
                <h1 class="text-2xl font-semibold">{{ $sub->title }}</h1>
                <p class="text-sm text-gray-500 mt-1">
                    Submitted by <span class="font-medium text-gray-700">{{ $sub->user->name }}</span>
                    ({{ $sub->user->email }}) &middot; {{ $sub->division }}
                </p>
            </div>
            @include('partials.status-badge', ['status' => $sub->status])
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
        </dl>

        @if ($sub->notes)
            <div class="mt-6 text-sm">
                <p class="text-gray-500">Notes from the owner</p>
                <p class="whitespace-pre-line">{{ $sub->notes }}</p>
            </div>
        @endif

        <div class="mt-6 flex flex-wrap gap-3 text-sm">
            @if ($sub->attachment_path)
                <a href="{{ route('qc-submissions.download', $sub) }}" class="rounded bg-gray-900 px-4 py-2 text-white hover:bg-gray-700">Download file</a>
            @else
                <span class="rounded border border-dashed border-gray-300 px-4 py-2 text-gray-400">No file attached</span>
            @endif
            @if ($sub->asset_url)
                <a href="{{ $sub->asset_url }}" target="_blank" rel="noopener" class="rounded border border-gray-300 px-4 py-2 hover:bg-gray-50">Open asset link</a>
            @endif
        </div>
    </div>

    <div class="mt-6 bg-white border border-gray-200 rounded-lg p-6">
        <h2 class="text-lg font-semibold">Review</h2>

        @if ($errors->any())
            <div class="mt-4 rounded border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800">
                {{ $errors->first() }}
            </div>
        @endif

        <form method="POST" action="{{ route('admin.status', $sub) }}" class="mt-4 space-y-4">
            @csrf

            <div>
                <p class="block text-sm font-medium mb-2">Status</p>
                <div class="flex flex-wrap gap-3">
                    @foreach ($statuses as $status)
                        <label class="cursor-pointer rounded-md p-1 has-checked:ring-2 has-checked:ring-gray-900">
                            <input type="radio" name="status" value="{{ $status->value }}" class="sr-only"
                                @checked(old('status', $sub->status->value) === $status->value)>
                            @include('partials.status-badge', ['status' => $status])
                        </label>
                    @endforeach
                </div>
            </div>

            <div>
                <label for="feedback" class="block text-sm font-medium mb-1">Comment</label>
                <textarea id="feedback" name="feedback" rows="4" placeholder="What should be fixed? Required for Needs revision."
                    class="w-full rounded border border-gray-300 px-3 py-2 text-sm">{{ old('feedback') }}</textarea>
            </div>

            <button type="submit" class="rounded bg-blue-600 px-4 py-2 text-sm text-white hover:bg-blue-500">Save status</button>
        </form>
    </div>

    @include('partials.history')
@endsection
