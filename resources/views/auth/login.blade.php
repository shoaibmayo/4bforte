@extends('layouts.app')

@section('title', 'Login – 4BForte')

@section('content')
<div class="max-w-md mx-auto px-4 py-16">
    <div class="bg-white border border-neutral-200 rounded-xl p-8">
        <h1 class="text-2xl font-semibold text-center mb-6">Log in</h1>
        <form action="{{ route('login') }}" method="POST" class="space-y-4">
            @csrf
            <div>
                <label class="block text-sm font-medium text-neutral-700 mb-1">Email</label>
                <input type="email" name="email" value="{{ old('email') }}" required autofocus class="w-full px-3 py-2 border border-neutral-300 rounded-lg focus:ring-2 focus:ring-neutral-900 focus:border-transparent">
                @error('email')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="block text-sm font-medium text-neutral-700 mb-1">Password</label>
                <input type="password" name="password" required class="w-full px-3 py-2 border border-neutral-300 rounded-lg focus:ring-2 focus:ring-neutral-900 focus:border-transparent">
                @error('password')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
            </div>
            <label class="flex items-center gap-2">
                <input type="checkbox" name="remember" class="rounded border-neutral-300">
                <span class="text-sm text-neutral-600">Remember me</span>
            </label>
            <button type="submit" class="w-full px-6 py-3 bg-neutral-900 text-white font-medium rounded-lg hover:bg-neutral-800">Log in</button>
        </form>
        <p class="mt-4 text-center text-sm text-neutral-500">Don't have an account? <a href="{{ route('register') }}" class="text-neutral-900 font-medium hover:underline">Register</a></p>
    </div>
</div>
@endsection
