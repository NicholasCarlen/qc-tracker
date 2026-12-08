@extends('layouts.app')

@section('title', 'New submission')

@section('content')
    <div class="max-w-xl bg-white border border-gray-200 rounded-lg p-6">
        <h1 class="text-xl font-semibold mb-6">New submission</h1>

        <form method="POST" action="{{ route('qc-submissions.store') }}" enctype="multipart/form-data" class="space-y-4">
            @csrf

            <div>
                <label for="title" class="block text-sm font-medium mb-1">Title</label>
                <input id="title" type="text" name="title" value="{{ old('title') }}" required
                    class="w-full rounded border border-gray-300 px-3 py-2">
                @error('title')
                    <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="division" class="block text-sm font-medium mb-1">Division</label>
                <input id="division" type="text" name="division" value="{{ old('division') }}" required
                    class="w-full rounded border border-gray-300 px-3 py-2">
                @error('division')
                    <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="deadline" class="block text-sm font-medium mb-1">Deadline</label>
                <input id="deadline" type="date" name="deadline" value="{{ old('deadline') }}" required
                    class="w-full rounded border border-gray-300 px-3 py-2">
                @error('deadline')
                    <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="asset_url" class="block text-sm font-medium mb-1">Asset URL (optional)</label>
                <input id="asset_url" type="url" name="asset_url" value="{{ old('asset_url') }}"
                    class="w-full rounded border border-gray-300 px-3 py-2">
                @error('asset_url')
                    <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="attachment" class="block text-sm font-medium mb-1">Attachment (optional, max 10 MB)</label>
                <input id="attachment" type="file" name="attachment" class="w-full text-sm">
                @error('attachment')
                    <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="notes" class="block text-sm font-medium mb-1">Notes (optional)</label>
                <textarea id="notes" name="notes" rows="4"
                    class="w-full rounded border border-gray-300 px-3 py-2">{{ old('notes') }}</textarea>
                @error('notes')
                    <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex gap-3">
                <button type="submit" class="rounded bg-gray-900 text-white px-4 py-2 hover:bg-gray-700">Save as draft</button>
                <a href="{{ route('qc-submissions.index') }}" class="rounded border border-gray-300 px-4 py-2">Cancel</a>
            </div>
        </form>
    </div>
@endsection
