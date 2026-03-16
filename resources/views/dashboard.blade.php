@extends('layouts.app')

@section('content')
<section class="hero-card">
    <div>
        <p class="eyebrow">Dashboard Overview</p>
        <h2>Welcome back, {{ auth()->user()->name ?? 'Admin' }}.</h2>
        <p class="hero-card__copy">Your admin area is now connected to Breeze authentication with a cleaner layout, proper navigation, and consistent styling.</p>
    </div>

    <div class="hero-card__badge">
        <span>Logged in as</span>
        <strong>{{ auth()->user()->email ?? 'user@example.com' }}</strong>
    </div>
</section>
@endsection
