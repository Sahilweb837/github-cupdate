@extends('layouts.app')

@section('title', 'Set New Password | CupDate')
@section('robots', 'noindex, nofollow')

@section('content')
<section class="auth-section section-cream">
    <div class="container narrow">
        <div class="auth-card">
            <h1 class="card-title">Choose a new password</h1>
            <p class="card-desc">Enter your new password below to regain access to your CupDate account.</p>

            <div id="firebaseResetStatus" class="alert-info mt-16" hidden></div>
            <div id="firebaseResetError" class="alert-error mt-16" hidden></div>

            @if ($errors->any())
                <div class="alert-error mt-16">{{ $errors->first() }}</div>
            @endif
            <form method="POST" action="{{ route('password.update') }}" id="resetPasswordForm" class="cupdate-form mt-16">
                @csrf
                <input type="hidden" name="token" value="{{ $token }}">
                <div class="form-group">
                    <label for="email">Email</label>
                    <input id="email" name="email" type="email" value="{{ old('email', $email) }}" autocomplete="email" required>
                </div>
                <div class="form-group">
                    <label for="password">New Password</label>
                    <input id="password" name="password" type="password" minlength="6" autocomplete="new-password" required>
                </div>
                <div class="form-group">
                    <label for="password_confirmation">Confirm Password</label>
                    <input id="password_confirmation" name="password_confirmation" type="password" minlength="6" autocomplete="new-password" required>
                </div>
                <button type="submit" id="resetSubmitBtn" class="btn btn-pink btn-full">Update Password</button>
            </form>
        </div>
    </div>
</section>
@endsection

@push('scripts')
<script type="module">
    import { getAuth, confirmPasswordReset, verifyPasswordResetCode } from "https://www.gstatic.com/firebasejs/13.5.1/firebase-auth.js";

    const params = new URLSearchParams(window.location.search);
    const oobCode = params.get('oobCode');
    const mode = params.get('mode');
    const form = document.getElementById('resetPasswordForm');
    const statusEl = document.getElementById('firebaseResetStatus');
    const errorEl = document.getElementById('firebaseResetError');
    const emailInput = document.getElementById('email');
    const passInput = document.getElementById('password');
    const confirmInput = document.getElementById('password_confirmation');

    if (oobCode && mode === 'resetPassword' && window.cupFirebaseApp && form) {
        const auth = getAuth(window.cupFirebaseApp);
        verifyPasswordResetCode(auth, oobCode).then((email) => {
            if (emailInput && !emailInput.value) emailInput.value = email;
        }).catch(() => {
            if (errorEl) {
                errorEl.textContent = 'This Firebase password reset link is invalid or expired.';
                errorEl.hidden = false;
            }
        });

        form.addEventListener('submit', async (e) => {
            e.preventDefault();
            if (errorEl) errorEl.hidden = true;
            if (passInput.value !== confirmInput.value) {
                if (errorEl) {
                    errorEl.textContent = 'Passwords do not match.';
                    errorEl.hidden = false;
                }
                return;
            }
            try {
                await confirmPasswordReset(auth, oobCode, passInput.value);
                if (statusEl) {
                    statusEl.textContent = 'Password updated! Redirecting to login...';
                    statusEl.hidden = false;
                }
                setTimeout(() => { window.location.href = "{{ route('login') }}"; }, 1200);
            } catch (err) {
                if (errorEl) {
                    errorEl.textContent = err?.message || 'Unable to update password. Please request a new reset link.';
                    errorEl.hidden = false;
                }
            }
        });
    }
</script>
@endpush
