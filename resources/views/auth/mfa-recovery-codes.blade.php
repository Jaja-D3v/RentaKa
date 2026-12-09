@extends('layouts.app')
@section('content')
<main class="grid min-h-[calc(100vh-73px)] place-items-center px-4 py-10">
    <x-card class="w-full max-w-lg p-6 sm:p-8 rentspace-enter">
        <div class="mb-6 flex items-start gap-4"><div class="grid size-11 shrink-0 place-items-center rounded-lg bg-rentspace-lime/55 text-rentspace-green"><i data-lucide="key-round" aria-hidden="true"></i></div><div><p class="text-xs font-bold uppercase tracking-[0.16em] text-rentspace-green">Save these now</p><h1 class="mt-2 text-3xl font-semibold tracking-tight">Recovery codes</h1></div></div>
        <x-alert type="warning" class="mb-5">Each code works once. Store them in a password manager; they will not be shown again.</x-alert>
        <div class="grid gap-2 sm:grid-cols-2">@foreach($codes as $code)<code class="rounded-lg border border-rentspace-line bg-rentspace-paper px-3 py-3 text-center text-sm font-bold tracking-wider">{{ $code }}</code>@endforeach</div>
        <a class="mt-6 inline-flex min-h-11 w-full items-center justify-center rounded-lg bg-rentspace-green px-4 py-2 text-sm font-semibold text-white" href="{{ route('dashboard') }}">I stored my codes</a>
    </x-card>
</main>
@endsection
