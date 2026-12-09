@extends('layouts.app')

@section('title', 'Create Free Account | CupDate')
@section('robots', 'noindex, nofollow')

@section('content')
<section class="auth-section section-cream">
    <div class="container auth-grid">
        <div class="auth-couple-side">
            <span class="eyebrow-pill"><x-icon name="heart" class="cup-icon-xs" /> Free &amp; Verified Community</span>
            <h1 class="hero-title mt-12">Meet someone genuine over coffee.</h1>
            <p class="hero-subtitle">Your credentials are protected with cryptographic password hashing. Free chat, free video calling, and real local discovery across 200+ Indian &amp; global cities.</p>

            <div class="auth-couple-showcase mt-20">
                <figure class="auth-couple-main">
                    <img src="{{ asset('images/real-couple-shimla.jpg') }}" alt="Real couple smiling together over warm coffee at a sunlit cafe window" loading="eager" decoding="async">
                    <figcaption>
                        <strong>Real Coffee Dates, Zero Paywalls</strong>
                        <span>Verified 18+ profiles · Women-friendly cafés · CupTV Live Video</span>
                    </figcaption>
                </figure>
                <figure class="auth-couple-mini">
                    <img src="{{ asset('images/real-couple-delhi.jpg') }}" alt="Couple laughing over afternoon coffee at an outdoor garden cafe" loading="lazy" decoding="async">
                </figure>
            </div>
        </div>

        <div class="auth-card">
            <h2 class="card-title">Create Free Account</h2>
            @if ($errors->any())
                <div class="alert-error">{{ $errors->first() }}</div>
            @endif

            <form method="POST" action="{{ route('register.submit', [], false) }}" class="cupdate-form mt-16">
                @csrf
                <div class="form-row-2">
                    <div class="form-group">
                        <label for="full_name">Full Name</label>
                        <input id="full_name" name="full_name" type="text" value="{{ old('full_name') }}" placeholder="Your full name" minlength="2" maxlength="100" required>
                        @error('full_name')<span class="form-error">{{ $message }}</span>@enderror
                    </div>
                    <div class="form-group">
                        <label for="email">Email Address</label>
                        <input id="email" name="email" type="email" value="{{ old('email') }}" placeholder="you@example.com" required>
                        @error('email')<span class="form-error">{{ $message }}</span>@enderror
                    </div>
                </div>

                <div class="form-row-2">
                    <div class="form-group">
                        <label for="dob">Date of Birth (18+)</label>
                        <input id="dob" name="dob" type="date" value="{{ old('dob', '1999-06-15') }}" required>
                        @error('dob')<span class="form-error">{{ $message }}</span>@enderror
                    </div>
                    <div class="form-group">
                        <div class="city-label-row">
                            <label for="city">Your City (All Cities)</label>
                            <button type="button" class="detect-location-btn" data-detect-location>
                                Auto-Detect Location
                            </button>
                        </div>
                        <select id="city" name="city" required data-city-select>
                            <option value="" disabled @selected(! old('city'))>Select your city...</option>
                            @foreach ($cityGroups as $groupName => $citiesInGroup)
                                <optgroup label="{{ $groupName }}">
                                    @foreach ($citiesInGroup as $c)
                                        <option value="{{ $c['name'] }}" data-state="{{ $c['state'] }}" @selected(old('city') === $c['name'])>{{ $c['name'] }}</option>
                                    @endforeach
                                </optgroup>
                            @endforeach
                        </select>
                        <small class="location-status-text" data-location-status aria-live="polite"></small>
                        @error('city')<span class="form-error">{{ $message }}</span>@enderror
                    </div>
                </div>

                <div class="form-row-2">
                    <div class="form-group">
                        <label for="gender">I am</label>
                        <select id="gender" name="gender" required>
                            <option value="female" @selected(old('gender') === 'female')>Woman</option>
                            <option value="male" @selected(old('gender') === 'male')>Man</option>
                            <option value="nonbinary" @selected(old('gender') === 'nonbinary')>Non-binary</option>
                            <option value="other" @selected(old('gender') === 'other')>Other</option>
                        </select>
                        @error('gender')<span class="form-error">{{ $message }}</span>@enderror
                    </div>
                    <div class="form-group">
                        <label for="preference">Interested in</label>
                        <select id="preference" name="preference" required>
                            <option value="everyone" @selected(old('preference') === 'everyone')>Everyone</option>
                            <option value="female" @selected(old('preference') === 'female')>Women</option>
                            <option value="male" @selected(old('preference') === 'male')>Men</option>
                        </select>
                        @error('preference')<span class="form-error">{{ $message }}</span>@enderror
                    </div>
                </div>

                <div class="form-group">
                    <label for="coffee_preference">Favorite Coffee</label>
                    <input id="coffee_preference" name="coffee_preference" type="text" value="{{ old('coffee_preference', 'Cappuccino') }}">
                </div>

                <div class="form-row-2">
                    <div class="form-group">
                        <label for="password">Password (min 6 characters)</label>
                        <input id="password" name="password" type="password" minlength="6" required>
                        @error('password')<span class="form-error">{{ $message }}</span>@enderror
                    </div>
                    <div class="form-group">
                        <label for="password_confirmation">Confirm Password</label>
                        <input id="password_confirmation" name="password_confirmation" type="password" minlength="6" required>
                    </div>
                </div>

                <button type="submit" class="btn btn-pink btn-full">Create My CupDate Account</button>
            </form>

            <p class="auth-switch">Already have an account? <a href="{{ route('login') }}" class="text-link">Login</a></p>
        </div>
    </div>
</section>
@endsection
