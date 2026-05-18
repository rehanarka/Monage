@extends('layouts.app')

@section('title', 'Profile - Monage')

@section('content')
@php
    $displayName = auth()->user()->name ?? auth()->user()->username ?? 'Monager';
    $displayEmail = auth()->user()->email ?? 'Email belum diatur';
@endphp
<main class="page-shell">
    <section class="panel overflow-hidden">
        <div class="bg-blue-700 px-5 py-8 text-white sm:px-8">
            <div class="flex flex-col gap-5 sm:flex-row sm:items-center">
                <img src="https://ui-avatars.com/api/?name={{ urlencode($displayName) }}&background=ffffff&color=1d4ed8"
                    alt="{{ $displayName }}"
                    class="h-24 w-24 rounded-lg border-4 border-white/40 object-cover shadow-sm">
                <div>
                    <p class="text-sm font-semibold uppercase tracking-wide text-blue-100">Profile</p>
                    <h1 class="mt-1 text-3xl font-bold tracking-normal">{{ $displayName }}</h1>
                    <p class="mt-2 text-sm text-blue-100">{{ $displayEmail }}</p>
                </div>
            </div>
        </div>
    </section>

    <section class="mt-6 grid gap-6 lg:grid-cols-2">
        <div class="panel p-6">
            <h2 class="text-lg font-bold text-slate-900">Profile Information</h2>
            <p class="mt-1 text-sm text-slate-500">Update nama dan email akun kamu.</p>

            <form method="POST" action="{{ route('profile.emailChange') }}" class="mt-5 space-y-4">
                @csrf
                @method('PUT')

                <div>
                    <label for="name" class="form-label">Name</label>
                    <input id="name" type="text" name="name" autocomplete="off" value="{{ auth()->user()->name ?? auth()->user()->username }}" class="form-control">
                </div>

                <div>
                    <label for="email" class="form-label">Email</label>
                    <input id="email" type="email" autocomplete="off" name="email" value="{{ auth()->user()->email }}" class="form-control">
                </div>

                @if (session('success_email'))
                    <p class="rounded-lg bg-emerald-50 px-4 py-3 text-sm text-emerald-700">{{ session('success_email') }}</p>
                @endif

                <button type="submit" class="btn-primary w-full sm:w-auto">Save Changes</button>
            </form>
        </div>

        <div class="panel p-6">
            <h2 class="text-lg font-bold text-slate-900">Change Password</h2>
            <p class="mt-1 text-sm text-slate-500">Gunakan OTP untuk mengamankan perubahan password.</p>

            <form id="updatePasswordForm" method="POST" action="{{ route('profile.passwordChange') }}" class="mt-5 space-y-4">
                @csrf
                @method('PUT')

                <div>
                    <label for="password" class="form-label">New Password</label>
                    <input id="password" type="password" autocomplete="off" name="password" class="form-control">
                </div>

                <div>
                    <label for="password_confirmation" class="form-label">Confirm New Password</label>
                    <input id="password_confirmation" type="password" autocomplete="off" name="password_confirmation" class="form-control">
                </div>

                <div>
                    <label for="otp" class="form-label">OTP</label>
                    <div class="grid gap-3 sm:grid-cols-[120px_auto]">
                        <input id="otp" type="text" maxlength="4" autocomplete="off" name="otp" class="form-control">
                        <button type="button" onclick="document.getElementById('sendOtpForm').submit();" class="btn-secondary">Send OTP</button>
                    </div>
                </div>

                @if ($errors->first())
                    <p class="rounded-lg bg-red-50 px-4 py-3 text-sm text-red-700">{{ $errors->first() }}</p>
                @endif
                @if (session('success_otp'))
                    <p class="rounded-lg bg-emerald-50 px-4 py-3 text-sm text-emerald-700">{{ session('success_otp') }}</p>
                @endif

                <button type="submit" class="btn-primary w-full sm:w-auto">Update Password</button>
            </form>

            <form id="sendOtpForm" action="{{ route('profile.password.otp') }}" method="POST" class="hidden">
                @csrf
            </form>
        </div>
    </section>
</main>
@endsection
