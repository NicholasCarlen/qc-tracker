<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Qualitus - QC Tracker</title>
    <link rel="icon" type="image/png" href="{{ asset('images/qualitus-mark.png') }}">
    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @endif
</head>
<body class="bg-white text-gray-900 antialiased">
    <header class="border-b border-gray-100">
        <div class="max-w-6xl mx-auto px-6 h-16 flex items-center justify-between">
            <a href="{{ url('/') }}" class="flex items-center gap-2 font-semibold">
                <img src="{{ asset('images/qualitus-mark.png') }}" alt="" class="h-8 w-8">
                Qualitus
            </a>

            <nav class="flex items-center gap-3 text-sm">
                @auth
                    <a href="{{ route('qc-submissions.index') }}" class="rounded-md bg-gray-900 px-4 py-2 font-medium text-white hover:bg-gray-700">
                        Go to submissions
                    </a>
                @else
                    <a href="{{ route('login') }}" class="px-3 py-2 font-medium text-gray-700 hover:text-gray-900">Log in</a>
                    <a href="{{ route('register') }}" class="rounded-md bg-gray-900 px-4 py-2 font-medium text-white hover:bg-gray-700">
                        Get started
                    </a>
                @endauth
            </nav>
        </div>
    </header>

    <main>
        <section class="max-w-6xl mx-auto px-6 py-20 grid gap-12 md:grid-cols-2 md:items-center">
            <div>
                <p class="text-sm font-medium text-blue-600">Quality control workflow</p>
                <h1 class="mt-3 text-4xl font-semibold tracking-tight md:text-5xl">
                    Every piece of work, reviewed before it ships.
                </h1>
                <p class="mt-5 text-lg text-gray-600">
                    Qualitus gives your team one place to submit work, collect reviewer feedback,
                    and keep a clear history of every revision.
                </p>

                <div class="mt-8 flex flex-wrap gap-3">
                    @auth
                        <a href="{{ route('qc-submissions.index') }}" class="rounded-md bg-gray-900 px-5 py-3 font-medium text-white hover:bg-gray-700">
                            Open my submissions
                        </a>
                    @else
                        <a href="{{ route('register') }}" class="rounded-md bg-gray-900 px-5 py-3 font-medium text-white hover:bg-gray-700">
                            Create an account
                        </a>
                        <a href="{{ route('login') }}" class="rounded-md border border-gray-300 px-5 py-3 font-medium text-gray-700 hover:bg-gray-50">
                            Log in
                        </a>
                    @endauth
                </div>
            </div>

            <div class="rounded-xl border border-gray-200 bg-gray-50 p-6 shadow-sm">
                <div class="rounded-lg border border-gray-200 bg-white p-5">
                    <div class="flex items-start justify-between gap-4">
                        <div>
                            <p class="font-semibold">Homepage banner</p>
                            <p class="text-sm text-gray-500">Design &middot; Revision 2</p>
                        </div>
                        @include('partials.status-badge', ['status' => App\Enums\QcStatus::Approved])
                    </div>

                    <ul class="mt-5 space-y-3 text-sm">
                        <li class="border-l-2 border-gray-200 pl-3">
                            <span class="font-medium">Member</span> submitted for QC
                        </li>
                        <li class="border-l-2 border-amber-300 pl-3">
                            <span class="font-medium">Reviewer</span> requested a revision
                            <p class="mt-1 text-gray-500">"Use the new logo in the header."</p>
                        </li>
                        <li class="border-l-2 border-gray-200 pl-3">
                            <span class="font-medium">Member</span> submitted revision 2
                        </li>
                        <li class="border-l-2 border-green-300 pl-3">
                            <span class="font-medium">Reviewer</span> approved
                        </li>
                    </ul>
                </div>
            </div>
        </section>

        <section class="border-t border-gray-100 bg-gray-50">
            <div class="max-w-6xl mx-auto px-6 py-16">
                <h2 class="text-2xl font-semibold tracking-tight">How it works</h2>
                <p class="mt-2 text-gray-600">Every submission moves through four clear steps.</p>

                <div class="mt-8 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
                    <div class="rounded-lg border border-gray-200 bg-white p-5">
                        @include('partials.status-badge', ['status' => App\Enums\QcStatus::Draft])
                        <p class="mt-3 font-medium">Prepare</p>
                        <p class="mt-1 text-sm text-gray-600">Add a title, deadline, link or file, and save it as a draft.</p>
                    </div>
                    <div class="rounded-lg border border-gray-200 bg-white p-5">
                        @include('partials.status-badge', ['status' => App\Enums\QcStatus::InQc])
                        <p class="mt-3 font-medium">Submit</p>
                        <p class="mt-1 text-sm text-gray-600">Send it to the reviewers when it is ready to be checked.</p>
                    </div>
                    <div class="rounded-lg border border-gray-200 bg-white p-5">
                        @include('partials.status-badge', ['status' => App\Enums\QcStatus::NeedsRevision])
                        <p class="mt-3 font-medium">Revise</p>
                        <p class="mt-1 text-sm text-gray-600">Read the reviewer's feedback, fix it, and submit the next revision.</p>
                    </div>
                    <div class="rounded-lg border border-gray-200 bg-white p-5">
                        @include('partials.status-badge', ['status' => App\Enums\QcStatus::Approved])
                        <p class="mt-3 font-medium">Approve</p>
                        <p class="mt-1 text-sm text-gray-600">Once it passes QC, the reviewer approves it and the work is done.</p>
                    </div>
                </div>
            </div>
        </section>

        <section class="max-w-6xl mx-auto px-6 py-16">
            <h2 class="text-2xl font-semibold tracking-tight">Built for teams that care about quality</h2>

            <div class="mt-8 grid gap-8 md:grid-cols-3">
                <div>
                    <p class="font-medium">Clear roles</p>
                    <p class="mt-2 text-sm text-gray-600">
                        Members create and submit their own work. Only reviewers can approve it or ask for changes.
                    </p>
                </div>
                <div>
                    <p class="font-medium">Feedback that is never skipped</p>
                    <p class="mt-2 text-sm text-gray-600">
                        A revision request always comes with written feedback, so the owner knows exactly what to fix.
                    </p>
                </div>
                <div>
                    <p class="font-medium">Full history</p>
                    <p class="mt-2 text-sm text-gray-600">
                        Every status change is saved with who made it and which revision it was, from first draft to approval.
                    </p>
                </div>
            </div>
        </section>

        @guest
            <section class="max-w-6xl mx-auto px-6 pb-20">
                <div class="rounded-xl bg-gray-900 px-8 py-12 text-center text-white">
                    <h2 class="text-2xl font-semibold tracking-tight">Ready to start your first review?</h2>
                    <p class="mt-2 text-gray-300">Create an account and submit your first piece of work in a few minutes.</p>
                    <a href="{{ route('register') }}" class="mt-6 inline-block rounded-md bg-white px-5 py-3 font-medium text-gray-900 hover:bg-gray-100">
                        Get started
                    </a>
                </div>
            </section>
        @endguest
    </main>

    <footer class="border-t border-gray-100">
        <div class="max-w-6xl mx-auto px-6 py-6 text-sm text-gray-500">
            &copy; {{ date('Y') }} Qualitus
        </div>
    </footer>
</body>
</html>
