@extends('layouts.app')

@section('title', 'Register – 4BForte')

@section('content')
<div class="max-w-md mx-auto px-4 py-16">
    <div class="bg-white border border-neutral-200 rounded-xl p-8">
        <h1 class="text-2xl font-semibold text-center mb-6">Create account</h1>
        <form action="{{ route('register') }}" method="POST" class="space-y-4">
            @csrf
            <div>
                <label class="block text-sm font-medium text-neutral-700 mb-1">Name</label>
                <input type="text" name="name" value="{{ old('name') }}" required autofocus class="w-full px-3 py-2 border border-neutral-300 rounded-lg focus:ring-2 focus:ring-neutral-900 focus:border-transparent">
                @error('name')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="block text-sm font-medium text-neutral-700 mb-1">Email</label>
                <input type="email" name="email" value="{{ old('email') }}" required class="w-full px-3 py-2 border border-neutral-300 rounded-lg focus:ring-2 focus:ring-neutral-900 focus:border-transparent">
                @error('email')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="block text-sm font-medium text-neutral-700 mb-1">Password</label>
                <input type="password" name="password" required class="w-full px-3 py-2 border border-neutral-300 rounded-lg focus:ring-2 focus:ring-neutral-900 focus:border-transparent">
                @error('password')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="block text-sm font-medium text-neutral-700 mb-1">Confirm password</label>
                <input type="password" name="password_confirmation" required class="w-full px-3 py-2 border border-neutral-300 rounded-lg focus:ring-2 focus:ring-neutral-900 focus:border-transparent">
            </div>
            <button type="submit" class="w-full px-6 py-3 bg-neutral-900 text-white font-medium rounded-lg hover:bg-neutral-800">Register</button>
        </form>
        <p class="mt-4 text-center text-sm text-neutral-500">Already have an account? <a href="{{ route('login') }}" class="text-neutral-900 font-medium hover:underline">Log in</a></p>
    </div>
</div>
@endsection
