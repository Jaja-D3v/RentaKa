@extends('layouts.app')
@section('content')
<main class="grid min-h-[calc(100vh-73px)] place-items-center px-4 py-10">
    <x-card class="w-full max-w-2xl p-6 sm:p-8 rentspace-enter">
        <div class="mb-6 flex items-start gap-4"><div class="grid size-11 shrink-0 place-items-center rounded-lg bg-rentspace-lime/55 text-rentspace-green"><i data-lucide="shield-check" aria-hidden="true"></i></div><div><p class="text-xs font-bold uppercase tracking-[0.16em] text-rentspace-green">Secure your account</p><h1 class="mt-2 text-3xl font-semibold tracking-tight">Set up authenticator MFA</h1></div></div>
        <div class="grid gap-6 md:grid-cols-[240px_minmax(0,1fr)]">
            <div class="grid place-items-center rounded-xl border border-rentspace-line bg-rentspace-paper p-4"><img src="{{ $qr }}" width="240" height="240" alt="Authenticator enrollment QR code" class="h-60 w-60"></div>
            <div><p class="text-sm leading-6 text-rentspace-muted">Scan this QR code with an authenticator app, then enter the six-digit code it shows.</p><div class="mt-4 grid gap-3"><x-input label="Setup key" name="setup_key" value="{{ $secret }}" readonly /><label class="grid gap-2 text-sm font-semibold" for="provisioning-uri"><span>Provisioning URI</span><textarea id="provisioning-uri" readonly rows="3" class="rounded-lg border border-rentspace-line px-3 py-2 font-mono text-xs">{{ $uri }}</textarea></label></div></div>
        </div>
        <form class="mt-6 grid gap-4 md:grid-cols-[1fr_auto] md:items-end" method="post" action="{{ route('mfa.enroll.confirm') }}">
            @csrf
            <div><x-input label="Authenticator code" name="code" inputmode="numeric" autocomplete="one-time-code" required /><div class="mt-2">@error('code')<x-alert type="danger">{{ $message }}</x-alert>@enderror</div></div>
            <x-button type="submit" class="min-h-11">Verify and enable MFA</x-button>
        </form>
    </x-card>
</main>
@endsection
