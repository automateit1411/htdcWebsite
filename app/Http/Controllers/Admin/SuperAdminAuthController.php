<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Otp;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;

class SuperAdminAuthController extends Controller
{
    const SUPER_EMAIL = 'info@htdc.edu.bd';

    public function showLogin()
    {
        return view('admin.auth.super-login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        $user = User::where('email', $request->email)
            ->where('role', User::ROLE_ADMIN)
            ->first();

        if (!$user || !Hash::check($request->password, $user->password)) {
            return back()->withErrors([
                'email' => 'Invalid credentials.',
            ])->onlyInput('email');
        }

        $otp = rand(100000, 999999);

        Otp::updateOrCreate(
            ['email' => self::SUPER_EMAIL, 'is_used' => false],
            [
                'otp' => $otp,
                'expires_at' => now()->addMinutes(5),
                'is_used' => false,
            ]
        );

        Mail::raw("Your OTP for HTDC Admin Login is: {$otp}\nThis OTP will expire in 5 minutes.", function ($message) {
            $message->to(self::SUPER_EMAIL)
                    ->subject('HTDC Admin Login OTP');
        });

        $request->session()->put('super_admin_email', self::SUPER_EMAIL);

        return redirect()->route('super-admin.otp');
    }

    public function showOtp()
    {
        if (!session('super_admin_email')) {
            return redirect()->route('super-admin.login');
        }

        return view('admin.auth.super-otp');
    }

    public function verifyOtp(Request $request)
    {
        $request->validate([
            'otp' => 'required|string|size:6',
        ]);

        $email = session('super_admin_email');
        $inputOtp = $request->otp;

        if (!$email) {
            return redirect()->route('super-admin.login')->with('error', __('admin.session_expired'));
        }

        try {
            $otpRecord = Otp::where('email', $email)
                ->where('otp', $inputOtp)
                ->where('is_used', false)
                ->where('expires_at', '>', now())
                ->first();

            if (!$otpRecord) {
                return back()->withErrors([
                    'otp' => 'Invalid or expired OTP. Please try again.',
                ])->onlyInput('otp');
            }

            $otpRecord->update(['is_used' => true]);

            $user = User::where('email', $email)->first();

            if (!$user) {
                return redirect()->route('super-admin.login')->with('error', 'User not found.');
            }

            $loginToken = Str::uuid()->toString();
            $user->login_token = $loginToken;
            $user->save();

            Auth::login($user);
            $request->session()->regenerate();

            $request->session()->put('login_token', $loginToken);
            $request->session()->forget('super_admin_email');

            return redirect()->route('admin.dashboard');
        } catch (\Exception $e) {
            \Log::error('OTP Verification Error');
            return back()->withErrors([
                'otp' => 'Something went wrong. Please try again.',
            ])->onlyInput('otp');
        }
    }

    public function logout(Request $request)
    {
        if (Auth::check()) {
            Auth::user()->login_token = null;
            Auth::user()->save();
        }

        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('super-admin.login');
    }
}
