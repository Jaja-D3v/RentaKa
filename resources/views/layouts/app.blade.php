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
                <form method="post" action="{{ route('logout') }}">@csrf<button class="text-rentspace-muted">Sign out</button></form>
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
                <form method="post" action="{{ route('logout') }}">@csrf<button class="text-rentspace-muted">Sign out</button></form>
            </nav>
        </header>
        <main>@if(session('status'))<p class="mx-auto max-w-4xl rounded-lg bg-rentspace-lime p-4">{{ session('status') }}</p>@endif @yield('content')</main>
    @endif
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
