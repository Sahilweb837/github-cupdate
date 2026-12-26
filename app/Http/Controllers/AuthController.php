<?php

namespace App\Http\Controllers;

use App\Data\SeoCities;
use App\Models\City;
use App\Models\InterestCategory;
use App\Models\User;
use App\Models\UserNotification;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function showLogin(): View
    {
        return view('auth.login');
    }

    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);
        $credentials['email'] = mb_strtolower(trim($credentials['email']));

        $user = User::where('email', $credentials['email'])->first();

        if (! $user || ! Hash::check($credentials['password'], (string) $user->password_hash)) {
            return back()->withInput($request->only('email'))
                ->withErrors(['email' => 'Invalid email or password.']);
        }

        if ($user->status === 'suspended') {
            return back()->withErrors(['email' => 'Your account has been suspended. Please contact support.']);
        }

        $rehash = Hash::needsRehash((string) $user->password_hash);

        Auth::login($user, $request->boolean('remember'));
        $request->session()->regenerate();
        $request->session()->forget('guest_mode');

        $updates = [
            'is_online' => true,
            'last_active' => now(),
        ];
        if ($rehash) {
            $updates['password_hash'] = Hash::make($credentials['password']);
        }
        $user->forceFill($updates)->saveQuietly();

        if ($user->isAdmin()) {
            return redirect()->intended(route('admin.dashboard'));
        }

        return redirect()->intended(route('app.discover'));
    }

    public function showRegister(): View
    {
        $interests = collect();
        try {
            if (\Illuminate\Support\Facades\Schema::hasTable('interest_categories')) {
                $interests = InterestCategory::where('is_active', true)->orderBy('name')->get();
            }
        } catch (\Throwable) {
            // Keep registration page resilient
        }

        return view('auth.register', [
            'cityGroups' => SeoCities::selectableGrouped(),
            'interests' => $interests,
        ]);
    }

    public function register(Request $request): RedirectResponse
    {
        $request->merge(['email' => mb_strtolower(trim((string) $request->input('email')))]);

        $dbCities = [];
        try {
            if (\Illuminate\Support\Facades\Schema::hasTable('cities')) {
                $dbCities = City::where('is_active', true)->pluck('name')->all();
            }
        } catch (\Throwable) {
        }

        $validCities = array_values(array_unique(array_merge(
            SeoCities::validCityNames(),
            $dbCities
        )));

        $data = $request->validate([
            'full_name' => ['required', 'string', 'min:2', 'max:100'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:6', 'confirmed'],
            'dob' => ['required', 'date', 'before:-18 years'],
            'gender' => ['required', 'in:male,female,nonbinary,other'],
            'preference' => ['required', 'in:male,female,everyone'],
            'city' => ['required', 'string', 'max:100', Rule::in($validCities)],
            'coffee_preference' => ['nullable', 'string', 'max:120'],
            'bio' => ['nullable', 'string', 'max:500'],
            'interests' => ['nullable', 'array'],
        ], [
            'dob.before' => 'You must be at least 18 years old to join CupDate.',
            'city.in' => 'Please select a valid city from the list or use Auto-Detect Location.',
        ]);

        $cityState = null;
        try {
            if (\Illuminate\Support\Facades\Schema::hasTable('cities')) {
                $cityState = City::where('name', $data['city'])->value('state');
            }
        } catch (\Throwable) {
        }
        $cityState = $cityState ?: SeoCities::resolveStateByCityName($data['city']);

        $attributes = [
            'full_name' => $data['full_name'],
            'email' => $data['email'],
            'password_hash' => Hash::make($data['password']),
            'dob' => $data['dob'],
            'gender' => $data['gender'],
            'preference' => $data['preference'],
            'city' => $data['city'],
            'state' => $cityState,
            'coffee_preference' => $data['coffee_preference'] ?? 'Cappuccino',
            'bio' => $data['bio'] ?? null,
            'interests' => json_encode($data['interests'] ?? ['Coffee Dates']),
            'avatar' => null,
            'role' => 'user',
            'status' => 'active',
            'profile_visible' => true,
            'is_online' => true,
            'last_active' => now(),
        ];

        // Optional profile fields were added in later migrations. Keep signup
        // usable during a partial deployment while preserving core account data.
        foreach (['state', 'coffee_preference', 'bio', 'interests', 'avatar', 'role', 'status', 'profile_visible', 'is_online', 'last_active'] as $column) {
            if (! \Illuminate\Support\Facades\Schema::hasColumn('users', $column)) {
                unset($attributes[$column]);
            }
        }

        $user = User::create($attributes);

        try {
            UserNotification::create([
                'user_id' => $user->id,
                'type' => 'security',
                'title' => 'Welcome to CupDate!',
                'content' => 'Complete your profile photo and verify your email to earn a trusted badge.',
                'is_read' => false,
                'created_at' => now(),
            ]);
        } catch (\Throwable $exception) {
            report($exception);
        }

        Auth::guard('web')->login($user);
        $request->session()->regenerate();
        $request->session()->forget('guest_mode');

        return redirect()->route('app.profile')->with('success', 'Account created and you are now signed in. Add your photo or start discovering.');
    }

    public function continueAsGuest(Request $request): RedirectResponse
    {
        $request->session()->put('guest_mode', true);

        return redirect()->route('public.discover')->with('info', 'Exploring CupDate in Guest Mode. Create a free account anytime to message or video call.');
    }

    public function showForgotPassword(): View
    {
        return view('auth.forgot-password');
    }

    public function sendResetLink(Request $request): RedirectResponse
    {
        $data = $request->validate(['email' => ['required', 'email', 'max:255']]);
        $email = mb_strtolower(trim($data['email']));
        $user = User::whereRaw('LOWER(email) = ?', [$email])->first();

        if ($user) {
            $token = Str::random(48);
            DB::table('password_reset_tokens')->updateOrInsert(
                ['email' => $email],
                ['token' => Hash::make($token), 'created_at' => now()]
            );

            $resetUrl = route('password.reset', ['token' => $token, 'email' => $user->email]);
            $mailSent = false;

            try {
                Mail::send('emails.password-reset', [
                    'user' => $user,
                    'resetUrl' => $resetUrl,
                ], function ($message) use ($user) {
                    $message->to($user->email, $user->full_name)
                        ->subject('Reset Your CupDate Password');
                });
                $mailSent = true;
            } catch (\Throwable $exception) {
                report($exception);
            }

            $mailer = (string) config('mail.default', 'log');
            $flash = back()->with('success', $mailSent
                ? 'We sent a password reset email to '.$user->email.'. Please check your inbox and spam folder.'
                : 'Password reset link generated! Use the verification link below to set a new password.');

            if (! $mailSent || in_array($mailer, ['log', 'array'], true) || app()->environment(['local', 'testing'])) {
                $flash->with('reset_link', $resetUrl);
            }

            return $flash;
        }

        return back()->with('success', 'If that email exists in CupDate, a password reset email has been sent.');
    }

    public function showResetPassword(Request $request, string $token): View
    {
        return view('auth.reset-password', [
            'token' => $token,
            'email' => $request->query('email', ''),
        ]);
    }

    public function resetPassword(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'token' => ['required'],
            'email' => ['required', 'email'],
            'password' => ['required', 'string', 'min:6', 'confirmed'],
        ]);

        $email = mb_strtolower(trim($data['email']));
        $record = DB::table('password_reset_tokens')->where('email', $email)->first();
        if (! $record || ! $record->created_at || now()->diffInMinutes($record->created_at) > 60 || ! Hash::check($data['token'], $record->token)) {
            return back()->withErrors(['email' => 'This password reset token is invalid or expired.']);
        }

        User::whereRaw('LOWER(email) = ?', [$email])->update([
            'password_hash' => Hash::make($data['password']),
        ]);

        DB::table('password_reset_tokens')->where('email', $email)->delete();

        return redirect()->route('login')->with('success', 'Your password has been updated. Please log in.');
    }

    public function verifyEmail(Request $request): RedirectResponse
    {
        if ($user = $request->user()) {
            $user->forceFill(['email_verified_at' => now()])->save();
        }

        return back()->with('success', 'Email verified successfully!');
    }

    public function logout(Request $request): RedirectResponse
    {
        if ($user = $request->user()) {
            $user->forceFill(['is_online' => false])->saveQuietly();
        }

        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home');
    }
}
