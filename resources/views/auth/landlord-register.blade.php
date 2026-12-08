@extends('layouts.app') @section('content')<section class="auth">
    <h1>List your property</h1>
    <form method="post">@csrf<label>Your name<input name="name" required></label><label>Business name<input name="business_name" required></label><label>Email<input type="email" name="email" required></label><label>Password (12+ characters)<input type="password" name="password" required></label><label>Confirm password<input type="password" name="password_confirmation" required></label><button class="button">Submit application</button></form>
</section>@endsection