@extends('layouts.app')
@section('content')
<x-page-header eyebrow="Account" title="Profile and settings" description="Update identity details and password with password reauthentication." />
<x-card class="max-w-2xl p-5 sm:p-6">
<form method="post" action="{{ route('account.settings.update') }}" class="grid gap-5">
@csrf @method('PATCH')
<div class="grid gap-4 sm:grid-cols-2"><x-input label="Name" name="name" value="{{ old('name',$user->name) }}" autocomplete="name" required /><x-input label="Email" name="email" type="email" value="{{ old('email',$user->email) }}" autocomplete="email" required /></div>
<div class="border-t border-rentspace-line pt-5"><h2 class="font-semibold">Change password</h2><p class="mt-1 text-sm text-rentspace-muted">Leave the new-password fields blank to keep the current password.</p></div>
<x-input label="Current password" name="current_password" type="password" autocomplete="current-password" required />
<div class="grid gap-4 sm:grid-cols-2"><x-input label="New password (12+ characters)" name="password" type="password" autocomplete="new-password" /><x-input label="Confirm new password" name="password_confirmation" type="password" autocomplete="new-password" /></div>
@if($errors->any())<x-alert type="danger"><ul class="list-disc pl-5">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></x-alert>@endif
<div class="flex justify-end"><x-button type="submit">Save changes</x-button></div>
</form>
</x-card>
@endsection
