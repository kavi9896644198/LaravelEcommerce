@extends('layouts.app')

@section('content')
    <section class="hero-card hero-card--compact">
        <div>
            <p class="eyebrow">Account Settings</p>
            <h2>Profile Management</h2>
            <p class="hero-card__copy">Keep your account information, password and security settings up to date.</p>
        </div>
    </section>

    <div class="profile-stack">
        <div class="profile-panel">
            @include('profile.partials.update-profile-information-form')
        </div>

        <div class="profile-panel">
            @include('profile.partials.update-password-form')
        </div>

        <div class="profile-panel">
            @include('profile.partials.delete-user-form')
        </div>
    </div>
@endsection
