<x-guest-layout>
    <div class="auth-card__header">
        <p class="eyebrow">Welcome Back</p>
        <h2>Login to your account</h2>
        <p>Use your registered email and password to open the dashboard.</p>
    </div>

    <x-auth-session-status class="form-status" :status="session('status')" />

    <form class="auth-form" method="POST" action="{{ route('login') }}">
        @csrf

        <div class="form-row">
            <x-input-label class="form-label" for="email" :value="__('Email Address')" />
            <x-text-input id="email" class="form-input" type="email" name="email" :value="old('email')" required autofocus autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="form-error" />
        </div>

        <div class="form-row">
            <div class="form-row__split">
                <x-input-label class="form-label" for="password" :value="__('Password')" />
                @if (Route::has('password.request'))
                    <a class="form-link" href="{{ route('password.request') }}">
                        {{ __('Forgot password?') }}
                    </a>
                @endif
            </div>

            <x-text-input id="password" class="form-input"
                type="password"
                name="password"
                required autocomplete="current-password" />

            <x-input-error :messages="$errors->get('password')" class="form-error" />
        </div>

        <div class="form-row">
            <label class="checkbox-row" for="remember_me">
                <input id="remember_me" type="checkbox" name="remember">
                <span>{{ __('Remember me') }}</span>
            </label>
        </div>

        <div class="form-actions">
            <a class="form-link" href="{{ route('register') }}">
                {{ __('Create account') }}
            </a>

            <x-primary-button class="button button--primary">
                {{ __('Log in') }}
            </x-primary-button>
        </div>
    </form>
</x-guest-layout>
