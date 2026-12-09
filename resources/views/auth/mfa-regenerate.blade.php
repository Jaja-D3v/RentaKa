@extends('layouts.app')
@section('content')
<main class="grid min-h-[calc(100vh-73px)] place-items-center px-4 py-10">
    <x-card class="w-full max-w-md p-6 sm:p-8 rentspace-enter">
        <p class="text-xs font-bold uppercase tracking-[0.16em] text-rentspace-green">MFA recovery</p><h1 class="mt-2 text-3xl font-semibold tracking-tight">Regenerate recovery codes</h1>
        <x-alert type="warning" class="mt-5">This permanently invalidates every existing recovery code. Save the new set immediately.</x-alert>
        <form class="mt-5 grid gap-4" method="post" action="{{ route('mfa.recovery-codes.regenerate') }}">
            @csrf
            <x-input label="Current password" name="password" type="password" autocomplete="current-password" required />
            <x-input label="Authenticator or recovery code" name="code" autocomplete="one-time-code" required />
            @error('code')<x-alert type="danger">{{ $message }}</x-alert>@enderror
            <x-button type="submit" onclick="return confirm('Replace all recovery codes?')">Generate new codes</x-button>
        </form>
    </x-card>
</main>
@endsection
