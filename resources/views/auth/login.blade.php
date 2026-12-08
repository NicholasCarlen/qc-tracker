@extends('layouts.app')

@section('title', 'Log in')

@section('content')
    <div class="max-w-sm mx-auto bg-white border border-gray-200 rounded-lg p-6">
        <h1 class="text-xl font-semibold mb-6">Log in</h1>

        <form method="POST" action="{{ route('login') }}" class="space-y-4">
            @csrf

            <div>
                <label for="email" class="block text-sm font-medium mb-1">Email</label>
                <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus
                    class="w-full rounded border border-gray-300 px-3 py-2">
                @error('email')
                    <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="password" class="block text-sm font-medium mb-1">Password</label>
                <input id="password" type="password" name="password" required
                    class="w-full rounded border border-gray-300 px-3 py-2">
                @error('password')
                    <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <label class="flex items-center gap-2 text-sm">
                <input type="checkbox" name="remember">
                Remember me
            </label>

            <button type="submit" class="w-full rounded bg-gray-900 text-white py-2 hover:bg-gray-700">Log in</button>
        </form>

        <p class="text-sm text-gray-600 mt-4">
            No account yet? <a href="{{ route('register') }}" class="underline">Register</a>
        </p>
    </div>
@endsection
