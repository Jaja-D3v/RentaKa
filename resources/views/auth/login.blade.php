@extends('layouts.app')
@section('content')
<main class="grid min-h-[calc(100vh-73px)] place-items-center px-4 py-10">
    <x-card class="w-full max-w-md p-6 sm:p-8 rentspace-enter">
        <div class="mb-7"><p class="text-xs font-bold uppercase tracking-[0.16em] text-rentspace-green">Secure sign in</p><h1 class="mt-2 text-3xl font-semibold tracking-tight">Welcome back</h1><p class="mt-2 text-sm text-rentspace-muted">Sign in to continue to your RentSpace workspace.</p></div>
        <form class="grid gap-4" method="post" action="{{ route('login') }}">
            @csrf
            <x-input label="Email" name="email" type="email" value="{{ old('email') }}" autocomplete="email" required />
            <x-input label="Password" name="password" type="password" autocomplete="current-password" required />
            @error('email')<x-alert type="danger">{{ $message }}</x-alert>@enderror
            <x-button type="submit" class="mt-2 min-h-11">Sign in</x-button>
        </form>
        <p class="mt-6 text-center text-sm text-rentspace-muted">Want to list a property? <a href="{{ route('landlords.register') }}" class="font-semibold text-rentspace-green">Submit an application</a></p>
    </x-card>
</main>
@endsection