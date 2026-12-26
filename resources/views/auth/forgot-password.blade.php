@extends('layouts.app')

@section('title', 'Forgot Password | CupDate')
@section('robots', 'noindex, nofollow')

@section('content')
<section class="auth-section section-cream">
    <div class="container narrow">
        <div class="auth-card">
            <h1 class="card-title">Reset your password</h1>
            <p class="card-desc">Enter your account email and we will send a secure password reset link to your inbox.</p>

            @if (session('success'))
                <div class="alert-success mt-16">{{ session('success') }}</div>
            @endif
            @if ($errors->any())
                <div class="alert-error mt-16">{{ $errors->first() }}</div>
            @endif
            @if (session('reset_link'))
                <div class="alert-info mt-16">
                    <strong>Reset Link:</strong> <a href="{{ session('reset_link') }}" class="text-link">Click here to reset password</a>
                </div>
            @endif

            <form method="POST" action="{{ route('password.email') }}" id="forgotPasswordForm" class="cupdate-form mt-16">
                @csrf
                <div class="form-group">
                    <label for="email">Email Address</label>
                    <input id="email" name="email" type="email" value="{{ old('email') }}" autocomplete="email" placeholder="you@example.com" required>
                </div>
                <button type="submit" id="forgotSubmitBtn" class="btn btn-pink btn-full">Send Password Reset Email</button>
            </form>

            <p class="muted-small mt-16" style="text-align:center;">
                Remembered your password? <a href="{{ route('login') }}" class="text-link">Back to Login</a>
            </p>
        </div>
    </div>
</section>
@endsection

@push('scripts')
<script type="module">
    import { getAuth, sendPasswordResetEmail } from "https://www.gstatic.com/firebasejs/13.5.1/firebase-auth.js";

    const form = document.getElementById('forgotPasswordForm');
    const emailInput = document.getElementById('email');
    const submitBtn = document.getElementById('forgotSubmitBtn');

    if (form && emailInput) {
        form.addEventListener('submit', async () => {
            const email = emailInput.value.trim();
            if (!email || !window.cupFirebaseApp) return;
            if (submitBtn) submitBtn.textContent = 'Sending reset email...';
            try {
                const auth = getAuth(window.cupFirebaseApp);
                await sendPasswordResetEmail(auth, email, {
                    url: "{{ route('login') }}",
                    handleCodeInApp: false
                });
            } catch (_) {
                // Backend CupDate reset email & token still handles delivery
            }
        });
    }
</script>
@endpush
