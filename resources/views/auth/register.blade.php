@extends('layouts.app')

@section('title', 'Register')

@section('content')
    <div class="max-w-sm mx-auto bg-white border border-gray-200 rounded-lg p-6">
        <h1 class="text-xl font-semibold mb-6">Create an account</h1>

        <form method="POST" action="{{ route('register') }}" class="space-y-4">
            @csrf

            <div>
                <label for="name" class="block text-sm font-medium mb-1">Name</label>
                <input id="name" type="text" name="name" value="{{ old('name') }}" required autofocus
                    class="w-full rounded border border-gray-300 px-3 py-2">
                @error('name')
                    <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="email" class="block text-sm font-medium mb-1">Email</label>
                <input id="email" type="email" name="email" value="{{ old('email') }}" required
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

            <div>
                <label for="password_confirmation" class="block text-sm font-medium mb-1">Confirm password</label>
                <input id="password_confirmation" type="password" name="password_confirmation" required
                    class="w-full rounded border border-gray-300 px-3 py-2">
            </div>

            <button type="submit" class="w-full rounded bg-gray-900 text-white py-2 hover:bg-gray-700">Register</button>
        </form>

        <p class="text-sm text-gray-600 mt-4">
            Already have an account? <a href="{{ route('login') }}" class="underline">Log in</a>
        </p>
    </div>
@endsection
