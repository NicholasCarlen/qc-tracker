@extends('layouts.guest')

@section('title', 'Register')

@section('content')
    <h1 class="text-xl font-semibold mb-6">Create an account</h1>

    <form method="POST" action="{{ route('register') }}" class="space-y-4">
        @csrf

        <div>
            <label for="name" class="block text-sm font-medium mb-1">Name</label>
            <input id="name" type="text" name="name" value="{{ old('name') }}" required autofocus
                class="w-full rounded border border-gray-300 px-3 py-2">
            @include('partials.error', ['field' => 'name'])
        </div>

        <div>
            <label for="email" class="block text-sm font-medium mb-1">Email</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" required
                class="w-full rounded border border-gray-300 px-3 py-2">
            @include('partials.error', ['field' => 'email'])
        </div>

        <div>
            <label for="password" class="block text-sm font-medium mb-1">Password</label>
            <input id="password" type="password" name="password" required
                class="w-full rounded border border-gray-300 px-3 py-2">
            @include('partials.error', ['field' => 'password'])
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
@endsection
