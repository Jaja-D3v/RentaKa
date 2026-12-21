<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="icon" type="image/svg+xml" href="{{ asset('images/brand/rentspace-favicon.svg') }}">
    <title>RentSpace</title>@unless(app()->environment('testing'))@vite(['resources/css/app.css'])@endunless
</head>
<body class="min-h-screen antialiased">
@auth
    @if(request()->routeIs(['home', 'listings.show', 'login', 'landlords.register', 'invitations.accept', 'mfa.*']))
        <header class="flex items-center justify-between border-b border-rentspace-line bg-white px-6 py-4">
            <a href="{{ route('home') }}" class="brand-logo-link"><x-brand-logo class="brand-logo brand-logo-header" /></a>
            <nav class="flex items-center gap-4 text-sm">
                <a href="{{ route('home') }}">Find apartments</a>
                <a href="{{ route('dashboard') }}" class="font-semibold">Dashboard</a>
                <form method="post" action="{{ route('logout') }}" data-logout-form>@csrf<button class="text-rentspace-muted">Sign out</button></form>
            </nav>
        </header>
        <main>@if(session('status'))<p class="mx-auto max-w-4xl rounded-lg bg-rentspace-lime p-4">{{ session('status') }}</p>@endif @yield('content')</main>
    @elseif(auth()->user()->role === 'ADMIN')
        <div class="min-h-screen bg-rentspace-paper">
            <x-sidebar />
            <div class="lg:pl-64">
                <x-top-navigation />
                <main class="mx-auto max-w-[1440px] px-4 py-6 sm:px-6 lg:px-8 lg:py-8">
                    @if(session('status'))
                        <x-alert type="success" class="mb-5">{{ session('status') }}</x-alert>
                    @endif
                    @yield('content')
                </main>
            </div>
        </div>
    @elseif(auth()->user()->role === 'SUPER_ADMIN')
        <div class="min-h-screen bg-rentspace-paper">
            <x-super-admin-sidebar />
            <div class="lg:pl-64">
                <x-super-admin-top-navigation />
                <main class="mx-auto max-w-[1440px] px-4 py-6 sm:px-6 lg:px-8 lg:py-8">
                    @if(session('status'))
                        <x-alert type="success" class="mb-5">{{ session('status') }}</x-alert>
                    @endif
                    @yield('content')
                </main>
            </div>
        </div>
    @elseif(auth()->user()->role === 'TENANT')
        <div class="min-h-screen bg-rentspace-paper">
            <x-tenant-sidebar />
            <div class="lg:pl-64">
                <x-tenant-top-navigation />
                <main class="mx-auto max-w-[1440px] px-4 py-6 sm:px-6 lg:px-8 lg:py-8">
                    @if(session('status'))
                        <x-alert type="success" class="mb-5">{{ session('status') }}</x-alert>
                    @endif
                    @yield('content')
                </main>
            </div>
        </div>
    @else
        <header class="flex items-center justify-between border-b border-rentspace-line bg-white px-6 py-4">
            <a href="{{ route('home') }}" class="brand-logo-link"><x-brand-logo class="brand-logo brand-logo-header" /></a>
            <nav class="flex items-center gap-4 text-sm"><a href="{{ route('dashboard') }}" class="font-semibold">Dashboard</a>
                <form method="post" action="{{ route('logout') }}" data-logout-form>@csrf<button class="text-rentspace-muted">Sign out</button></form>
            </nav>
        </header>
        <main>@if(session('status'))<p class="mx-auto max-w-4xl rounded-lg bg-rentspace-lime p-4">{{ session('status') }}</p>@endif @yield('content')</main>
    @endif
    <dialog class="logout-confirmation m-auto w-[calc(100%-2rem)] max-w-md overflow-hidden rounded-xl border border-rentspace-line bg-white p-0 text-rentspace-ink shadow-rentspace-card" data-logout-modal aria-labelledby="logout-modal-title" aria-describedby="logout-modal-description">
        <div class="p-5 sm:p-6">
            <div class="flex items-start justify-between gap-4">
                <div class="grid size-11 shrink-0 place-items-center rounded-lg bg-rentspace-lime text-rentspace-green">
                    <i data-lucide="log-out" class="size-5" aria-hidden="true"></i>
                </div>
                <button type="button" class="grid size-9 place-items-center rounded-lg text-rentspace-muted transition hover:bg-rentspace-paper focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-rentspace-green" data-logout-close aria-label="Close logout confirmation">
                    <i data-lucide="x" class="size-5" aria-hidden="true"></i>
                </button>
            </div>
            <h2 id="logout-modal-title" class="mt-4 text-lg font-semibold tracking-tight">Confirm Logout</h2>
            <p id="logout-modal-description" class="mt-2 text-sm leading-6 text-rentspace-muted">Are you sure you want to log out of your account?</p>
            <div class="mt-6 flex flex-col-reverse gap-3 sm:flex-row sm:justify-end">
                <button type="button" class="inline-flex min-h-10 items-center justify-center rounded-lg border border-rentspace-line px-4 text-sm font-semibold text-rentspace-ink transition hover:bg-rentspace-paper focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-rentspace-green" data-logout-cancel>Cancel</button>
                <button type="button" class="inline-flex min-h-10 items-center justify-center gap-2 rounded-lg bg-rentspace-green px-4 text-sm font-semibold text-white shadow-sm transition hover:bg-rentspace-ink focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-rentspace-green" data-logout-confirm><i data-lucide="log-out" class="size-4" aria-hidden="true"></i>Log Out</button>
            </div>
        </div>
    </dialog>
@else
    <header class="public-nav{{ request()->routeIs('home') ? ' public-nav-home' : '' }}" data-public-nav>
        <div class="public-nav-bar"><a href="{{ route('home') }}" class="public-nav-brand"><x-brand-logo compact class="brand-logo brand-logo-public" /></a><nav class="public-nav-desktop" aria-label="Public navigation"><a href="{{ route('home') }}">Find apartments</a><a href="{{ route('login') }}">Sign in</a><a class="public-nav-primary" href="{{ route('login', ['mode' => 'application']) }}">List your space</a></nav><button type="button" class="public-nav-toggle" aria-label="Open navigation" aria-expanded="false" aria-controls="public-nav-menu" data-public-nav-toggle><span></span><span></span></button></div>
        <nav id="public-nav-menu" class="public-nav-mobile" aria-label="Mobile public navigation" hidden><a href="{{ route('home') }}">Find apartments</a><a href="{{ route('login') }}">Sign in</a><a class="public-nav-primary" href="{{ route('login', ['mode' => 'application']) }}">List your space</a></nav>
    </header>
    <main>@if(session('status'))<p class="mx-auto max-w-4xl rounded-lg bg-rentspace-lime p-4">{{ session('status') }}</p>@endif @yield('content')</main>
@endauth
@unless(app()->environment('testing'))@vite(['resources/js/app.js'])@endunless
</body>
</html>
