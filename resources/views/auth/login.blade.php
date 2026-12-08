@extends('layouts.app') @section('content')<section class="auth">
    <h1>Welcome back</h1>
    <form method="post" action="{{ route('login') }}">@csrf<label>Email<input type="email" name="email" required value="{{ old('email') }}"></label><label>Password<input type="password" name="password" required></label>@error('email')<p class="error">{{ $message }}</p>@enderror<button class="button">Sign in</button></form>
</section>@endsection