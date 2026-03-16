<x-guest-layout>
    <div class="auth-card__header">
        <p class="eyebrow">Create Account</p>
        <h2>Register for dashboard access</h2>
        <p>Complete the form below and you will be redirected to the dashboard after signup.</p>
    </div>

    <form class="auth-form" method="POST" action="{{ route('register') }}">
        @csrf

        <div class="form-row">
            <x-input-label class="form-label" for="name" :value="__('Full Name')" />
            <x-text-input id="name" class="form-input" type="text" name="name" :value="old('name')" required autofocus autocomplete="name" />
            <x-input-error :messages="$errors->get('name')" class="form-error" />
        </div>

        <div class="form-row">
            <x-input-label class="form-label" for="email" :value="__('Email Address')" />
            <x-text-input id="email" class="form-input" type="email" name="email" :value="old('email')" required autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="form-error" />
        </div>

        <div class="form-row">
            <x-input-label class="form-label" for="password" :value="__('Password')" />

            <x-text-input id="password" class="form-input"
                type="password"
                name="password"
                required autocomplete="new-password" />

            <x-input-error :messages="$errors->get('password')" class="form-error" />
        </div>

        <div class="form-row">
            <x-input-label class="form-label" for="password_confirmation" :value="__('Confirm Password')" />

            <x-text-input id="password_confirmation" class="form-input"
                type="password"
                name="password_confirmation" required autocomplete="new-password" />

            <x-input-error :messages="$errors->get('password_confirmation')" class="form-error" />
        </div>

        <div class="form-actions">
            <a class="form-link" href="{{ route('login') }}">
                {{ __('Already registered?') }}
            </a>

            <x-primary-button class="button button--primary">
                {{ __('Register') }}
            </x-primary-button>
        </div>
    </form>
</x-guest-layout>
