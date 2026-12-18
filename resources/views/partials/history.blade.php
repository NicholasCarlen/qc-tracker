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
