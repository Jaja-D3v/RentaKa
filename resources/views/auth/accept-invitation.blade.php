@extends('layouts.app') @section('content')<section class="auth">
    <h1>Activate your tenant account</h1>
    <form method="post">@csrf<label>Name<input name="name" required></label><label>Password<input type="password" name="password" required></label><label>Confirm password<input type="password" name="password_confirmation" required></label><button class="button">Activate account</button></form>
</section>@endsection