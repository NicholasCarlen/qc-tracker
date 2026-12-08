<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'QC Tracker')</title>
    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @endif
</head>
<body class="bg-gray-50 text-gray-900 min-h-screen flex flex-col items-center justify-center px-4">
    <a href="{{ url('/') }}" class="text-2xl font-semibold mb-6">QC Tracker</a>

    <div class="w-full max-w-sm bg-white border border-gray-200 rounded-lg p-6">
        @include('partials.flash')

        @yield('content')
    </div>
</body>
</html>
