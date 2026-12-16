@extends('layouts.app')

@section('content')
<main class="auth-split-page">
    <section class="auth-split-shell rentspace-enter" data-auth-split data-mode="{{ request('mode') === 'application' ? 'application' : 'login' }}" aria-label="RentSpace authentication">
        <aside class="auth-split-brand" aria-label="RentSpace">
            <div class="auth-split-brand-content">
                <a href="{{ route('home') }}" class="auth-split-logo"><x-brand-logo theme="dark" class="brand-logo brand-logo-auth" /></a>
                <div><p class="ios-eyebrow">A better way home</p><h1>Spaces made<br>for living.</h1><p>Find verified rentals, manage your property, and keep every detail in one calm workspace.</p></div>
                <div class="auth-split-accent" aria-hidden="true"><span></span><span></span><span></span></div>
            </div>
        </aside>
        <section class="auth-split-form-panel" aria-live="polite">
            <div class="auth-split-form auth-split-login-form" data-auth-form="login">
                <div class="auth-split-heading"><p class="ios-eyebrow">RentSpace account</p><h2>Welcome back</h2><p>Sign in to manage your RentSpace workspace.</p></div>
                <form method="post" action="{{ route('login') }}" data-login-form>
                    @csrf
                    <label class="auth-login-field" for="login-email"><span>Email address</span><input id="login-email" name="email" type="email" value="{{ old('email') }}" autocomplete="email" inputmode="email" required></label>
                    <label class="auth-login-field" for="login-password"><span>Password</span><span class="auth-password-control"><input id="login-password" name="password" type="password" autocomplete="current-password" required><button type="button" data-password-toggle aria-controls="login-password" aria-label="Show password">Show</button></span></label>
                    <label class="auth-remember"><input name="remember" type="checkbox" value="1" @checked(old('remember'))><span>Keep me signed in</span></label>
                    <x-button type="submit" class="auth-login-submit">Sign in</x-button>
                    <p class="auth-login-error" data-login-error role="alert" aria-live="assertive" @if(!$errors->has('email') && !$errors->has('password')) hidden @endif><i data-lucide="shield-alert" aria-hidden="true"></i><span>{{ $errors->has('email') || $errors->has('password') ? 'Invalid username or password.' : '' }}</span></p>
                </form>
                <p class="auth-login-register"><span>Want to list a property?</span> <button type="button" data-auth-switch="application">Submit an application</button></p>
            </div>
            <div class="auth-split-form auth-split-application-form" data-auth-form="application" data-application-workflow data-step="1" aria-hidden="true">
                <div class="auth-split-heading"><p class="ios-eyebrow">Landlord application</p><h2>List your property</h2><p>Submit your workspace application for Super Admin review.</p></div>
                <p class="auth-application-progress" aria-live="polite"><span data-application-progress>Step 1 of 2</span></p>
                <form method="post" action="{{ route('landlords.register') }}" data-application-form novalidate>
                    @csrf
                    @if($errors->any())
                        <x-alert type="danger"><ul class="list-disc pl-5">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></x-alert>
                    @endif
                    <div class="auth-application-step" data-application-step="1">
                        <label class="auth-login-field" for="application-name"><span>Your name</span><input id="application-name" name="name" value="{{ old('name') }}" autocomplete="name" required></label>
                        <label class="auth-login-field" for="application-business"><span>Business name</span><input id="application-business" name="business_name" value="{{ old('business_name') }}" required></label>
                        <label class="auth-login-field" for="application-email"><span>Email address</span><input id="application-email" name="email" type="email" value="{{ old('email') }}" autocomplete="email" required></label>
                        <button type="button" class="auth-login-submit auth-application-next" data-application-next>Continue</button>
                    </div>
                    <div class="auth-application-step" data-application-step="2">
                        <label class="auth-login-field" for="application-password"><span>Password <small>(12+ characters)</small></span><span class="auth-password-control"><input id="application-password" name="password" type="password" autocomplete="new-password" required><button type="button" data-password-toggle aria-controls="application-password" aria-label="Show password">Show</button></span></label>
                        <label class="auth-login-field" for="application-password-confirmation"><span>Confirm password</span><input id="application-password-confirmation" name="password_confirmation" type="password" autocomplete="new-password" required></label>
                        <div class="auth-application-actions"><button type="button" class="auth-application-back" data-application-back>Back</button><x-button type="submit" class="auth-login-submit">Submit application</x-button></div>
                    </div>
                </form>
                <p class="auth-login-register"><button type="button" data-auth-switch="login">&larr; Back to Sign in</button></p>
            </div>
        </section>
    </section>
</main>
@endsection
