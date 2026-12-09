@extends('layouts.app')
@section('content')
<main class="grid min-h-[calc(100vh-73px)] place-items-center px-4 py-10">
    <x-card class="w-full max-w-md p-6 sm:p-8 rentspace-enter">
        <div class="mb-7 flex items-start gap-4"><div class="grid size-11 shrink-0 place-items-center rounded-lg bg-rentspace-lime/55 text-rentspace-green"><i data-lucide="shield-check" aria-hidden="true"></i></div><div><p class="text-xs font-bold uppercase tracking-[0.16em] text-rentspace-green">Multi-factor authentication</p><h1 class="mt-2 text-3xl font-semibold tracking-tight">Verify your account</h1></div></div>
        <p class="mb-5 text-sm leading-6 text-rentspace-muted">Enter the six-digit authenticator code or an unused recovery code.</p>
        <form class="grid gap-4" method="post" action="{{ route('mfa.verify') }}">
            @csrf
            <x-input label="Verification code" name="code" inputmode="numeric" autocomplete="one-time-code" required autofocus />
            @error('code')<x-alert type="danger">{{ $message }}</x-alert>@enderror
            <x-button type="submit" class="mt-2 min-h-11">Continue</x-button>
        </form>
    </x-card>
</main>
@endsection
