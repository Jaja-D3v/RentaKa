<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>RentSpace</title>@unless(app()->environment('testing'))@vite(['resources/css/app.css'])@endunless
</head>

<body>
    <header class="nav"><a href="{{ route('home') }}" class="brand">Rent<span>Space</span></a>
        <nav><a href="{{ route('home') }}">Find apartments</a>@auth <a href="{{ route('dashboard') }}">Dashboard</a>
            <form method="post" action="{{ route('logout') }}">@csrf<button class="link-button">Sign out</button></form>@else <a href="{{ route('login') }}">Sign in</a><a class="button" href="{{ route('landlords.register') }}">List your space</a>@endauth
        </nav>
    </header>
    <main>@if(session('status'))<p class="notice">{{ session('status') }}</p>@endif @yield('content')</main>
</body>

</html>