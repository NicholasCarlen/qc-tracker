<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Qualitus') - Qualitus</title>
    <link rel="icon" type="image/png" href="{{ asset('images/qualitus-mark.png') }}">
    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @endif
</head>
<body class="bg-gray-50 text-gray-900 min-h-screen">
    @include('partials.nav')

    <main class="max-w-5xl mx-auto px-4 py-8">
        @include('partials.flash')

        @yield('content')
    </main>
</body>
</html>
