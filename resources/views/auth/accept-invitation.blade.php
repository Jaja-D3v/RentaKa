@extends('layouts.app')
@section('content')
<main class="grid min-h-[calc(100vh-73px)] place-items-center px-4 py-10">
    <x-card class="w-full max-w-md p-6 sm:p-8 rentspace-enter">
        <div class="mb-7"><p class="text-xs font-bold uppercase tracking-[0.16em] text-rentspace-green">Tenant invitation</p><h1 class="mt-2 text-3xl font-semibold tracking-tight">Activate your account</h1><p class="mt-2 text-sm text-rentspace-muted">Create your tenant account using this secure invitation.</p></div>
        <form class="grid gap-4" method="post" action="{{ route('invitations.accept', $token) }}">
            @csrf
            <x-input label="Name" name="name" autocomplete="name" required />
            <x-input label="Password" name="password" type="password" autocomplete="new-password" required />
            <x-input label="Confirm password" name="password_confirmation" type="password" autocomplete="new-password" required />
            @if($errors->any())<x-alert type="danger"><ul class="list-disc pl-5">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></x-alert>@endif
            <x-button type="submit" class="mt-2 min-h-11">Activate account</x-button>
        </form>
    </x-card>
</main>
@endsection