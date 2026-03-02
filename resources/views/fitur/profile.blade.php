@extends('layouts.auth')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-blue-500 to-indigo-600 py-10 px-4">
    <div class="max-w-5xl mx-auto space-y-8">
        <div class="bg-white/20 backdrop-blur-lg rounded-2xl p-6 shadow-xl border border-white/30 flex items-center gap-6">
            <div class="relative">
                <img src="https://ui-avatars.com/api/?name={{ urlencode(auth()->user()->name) }}"
                    class="w-24 h-24 rounded-full object-cover border-4 border-white shadow-md">
            </div>
            <div>
                <h2 class="text-2xl font-bold text-white">{{ auth()->user()->name }}</h2>
                <p class="text-white/80">{{ auth()->user()->email }}</p>
            </div>
        </div>
        <div class="grid md:grid-cols-2 gap-6">
            <div class="bg-white rounded-2xl shadow-lg p-6">
                <h3 class="text-lg font-semibold mb-4">Profile Information</h3>

                <form method="POST" action="{{ route('profile.emailChange') }}">
                    @csrf
                    @method('PUT')

                    <div class="space-y-4">
                        <div>
                            <label class="block text-sm font-medium">Name</label>
                            <input type="text" name="name" autocomplete="off" value="{{ auth()->user()->name }}"
                                class="w-full mt-1 px-4 py-2 rounded-lg border border-slate-200 focus:ring-2 focus:ring-blue-400 outline-none">
                        </div>

                        <div>
                            <label class="block text-sm font-medium">Email</label>
                            <input type="email" autocomplete="off" name="email" value="{{ auth()->user()->email }}"
                                class="w-full mt-1 px-4 py-2 rounded-lg border border-slate-200 focus:ring-2 focus:ring-blue-400 outline-none">
                        </div>

                        <button type="submit"
                                class="mt-2 bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg shadow transition">
                            Save Changes
                        </button>
                        @if (session('success_email'))
                            <p class="text-green-500 text-sm text-center">{{ session('success_email') }}</p>
                        @endif
                    </div>
                </form>
            </div>

            <div class="bg-white rounded-2xl shadow-lg p-6">
                <h3 class="text-lg font-semibold mb-4">Change Password</h3>

            <div class="">
            <form id="updatePasswordForm" method="POST" action="{{ route('profile.passwordChange') }}"class="space-y-4">
                @csrf
                @method('PUT')
                <div>
                    <label class="block text-sm font-medium">New Password</label>
                    <input type="password" autocomplete="off" name="password" class="w-full mt-1 px-4 py-2 rounded-lg border border-slate-200 focus:ring-2 focus:ring-blue-400 outline-none">
                </div>

                <div>
                    <label class="block text-sm font-medium">Confirm New Password</label>
                    <input type="password" autocomplete="off" name="password_confirmation" class="w-full mt-1 px-4 py-2 rounded-lg border border-slate-200 focus:ring-2 focus:ring-blue-400 outline-none">
                </div>

                <div>
                    <label class="block text-sm font-medium">OTP</label>
                    <div class="flex items-center gap-3 mt-1">
                        <input type="text" maxlength="4" autocomplete="off" name="otp" class="w-24 px-4 py-2 rounded-lg border border-slate-200 focus:ring-2 focus:ring-blue-400 outline-none">
                        <button type="button"onclick="document.getElementById('sendOtpForm').submit();"class="bg-slate-200 rounded-lg px-3 py-2 text-sm font-semibold hover:bg-slate-300 active:scale-95 transition">Send OTP</button>
                    </div>
                </div>
                
                <button type="submit"class="mt-2 bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg shadow transition">Update Password</button>
                @if ($errors->first())
                    <p class="text-red-500 text-sm text-center">{{ $errors->first() }}</p>
                @endif
                @if (session('success_otp'))
                    <p class="text-green-500 text-sm text-center">{{ session('success_otp') }}</p>
                @endif
            </form>

            <form id="sendOtpForm" action="{{ route('profile.password.otp') }}" method="POST" class="hidden">
                @csrf
            </form>

        </div>
            </div>
        </div>

    </div>
</div>
@endsection