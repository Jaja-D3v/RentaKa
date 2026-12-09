@extends('layouts.app')
@section('content')
<main class="grid min-h-[calc(100vh-73px)] place-items-center px-4 py-10">
    <x-card class="w-full max-w-lg p-6 sm:p-8 rentspace-enter">
        <div class="mb-7"><p class="text-xs font-bold uppercase tracking-[0.16em] text-rentspace-green">Landlord application</p><h1 class="mt-2 text-3xl font-semibold tracking-tight">List your property</h1><p class="mt-2 text-sm text-rentspace-muted">Submit your workspace application for Super Admin review.</p></div>
        <form class="grid gap-4" method="post" action="{{ route('landlords.register') }}">
            @csrf
            <x-input label="Your name" name="name" value="{{ old('name') }}" autocomplete="name" required />
            <x-input label="Business name" name="business_name" value="{{ old('business_name') }}" required />
            <x-input label="Email" name="email" type="email" value="{{ old('email') }}" autocomplete="email" required />
            <x-input label="Password (12+ characters)" name="password" type="password" autocomplete="new-password" required />
            <x-input label="Confirm password" name="password_confirmation" type="password" autocomplete="new-password" required />
            @if($errors->any())<x-alert type="danger"><ul class="list-disc pl-5">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></x-alert>@endif
            <x-button type="submit" class="mt-2 min-h-11">Submit application</x-button>
        </form>
    </x-card>
</main>
@endsection