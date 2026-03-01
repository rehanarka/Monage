<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;

class ProfileController extends Controller
{
    public function updateEmail(Request $request)
    {
        $user = auth()->user();
        $request->validate([
            'email' => 'nullable|email|unique:users,email,'. $user->id,
            'name' => 'nullable|string|max:255'
        ]);

        $user->update([
            'email' => $request->email,
            'name' => $request->name,
        ]);
        return back()->with('success_email', 'Profile updated successfully.');
    }

    public function updatePassword(Request $request)
    {
        $request->validate([
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            'password_confirmation' => ['required', 'string', 'min:8', 'same:password'],
            'otp' => ['required', 'digits:4'],
        ]);

        $user = auth()->user();
        $expiresAt = session('otp_expires_at');

        if (!Hash::check($request->otp, $user->otp)) {
            return back()->withErrors('invalid_otp','Invalid OTP. Please try again.') ->withInput();
        }
        $user->update([
            'password' => Hash::make($request->password),
            'otp' => null,
        ]);
        session()->forget('otp_expires_at');
        return back()->with('success_password', 'Password updated successfully.');
    }

    public function sendOtp()
    {
        $user = auth()->user();

        if (!$user->email) {
            return back()->withErrors('email_empty','Please set an email address first.');
        }

        $otp = rand(1000, 9999);
        $user->update(['otp' => Hash::make($otp)]);
        session(['otp_expires_at' => now()->addMinutes(5)->timestamp]);

        Mail::raw("Your OTP for Monage Password Reset is: $otp (expired in 5 minutes)", function ($m) use ($user) {
            $m->to($user->email)->subject('Monage OTP for Password Reset');
        });

        return back()->with('success_otp', 'OTP sent to your email.');
    }
}
