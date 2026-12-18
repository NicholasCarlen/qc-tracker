<nav class="bg-white border-b border-gray-200">
    <div class="max-w-5xl mx-auto px-4 h-14 flex items-center justify-between">
        <a href="{{ url('/') }}" class="flex items-center gap-2 font-semibold">
            <img src="{{ asset('images/qualitus-mark.png') }}" alt="" class="h-7 w-7">
            Qualitus
        </a>

        <div class="flex items-center gap-4 text-sm">
            <a href="{{ route('qc-submissions.index') }}" class="hover:underline">Submissions</a>
            <a href="{{ route('qc-submissions.create') }}" class="hover:underline">New submission</a>
            @can('reviewAny', App\Models\QcSubmission::class)
                <a href="{{ route('admin.index') }}" class="font-medium text-blue-600 hover:underline">Admin</a>
            @endcan
            <span class="text-gray-500">{{ auth()->user()->name }} ({{ auth()->user()->role }})</span>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="text-red-600 hover:underline">Log out</button>
            </form>
        </div>
    </div>
</nav>
