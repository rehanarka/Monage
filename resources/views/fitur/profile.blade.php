<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    @vite('resources/css/app.css')
    <title>Profile</title>
</head>
<body class="bg-slate-200 min-h-screen">
@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-blue-500 to-indigo-600 py-10 px-4">

    <div class="max-w-5xl mx-auto space-y-8">

        <!-- Profile Header -->
        <div class="bg-white/20 backdrop-blur-lg rounded-2xl p-6 shadow-xl border border-white/30 flex items-center gap-6">
            
            <div class="relative">
                <img src="https://ui-avatars.com/api/?name={{ urlencode(auth()->user()->name) }}" 
                     class="w-24 h-24 rounded-full object-cover border-4 border-white shadow-md">
            </div>

            <div>
                <h2 class="text-2xl font-bold text-white">
                    {{ auth()->user()->name }}
                </h2>
                <p class="text-white/80">
                    {{ auth()->user()->email }}
                </p>
            </div>

        </div>

        <!-- Cards -->
        <div class="grid md:grid-cols-2 gap-6">

            <!-- Update Profile -->
            <div class="bg-white rounded-2xl shadow-lg p-6">
                <h3 class="text-lg font-semibold mb-4">Profile Information</h3>

                <form method="POST" action="#">
                    @csrf
                    @method('PUT')

                    <div class="space-y-4">
                        <div>
                            <label class="block text-sm font-medium">Name</label>
                            <input type="text" name="name"
                                value="{{ auth()->user()->name }}"
                                class="w-full mt-1 px-4 py-2 rounded-lg border border-slate-200 focus:ring-2 focus:ring-blue-400 outline-none">
                        </div>

                        <div>
                            <label class="block text-sm font-medium">Email</label>
                            <input type="email" name="email"
                                value="{{ auth()->user()->email }}"
                                class="w-full mt-1 px-4 py-2 rounded-lg border border-slate-200 focus:ring-2 focus:ring-blue-400 outline-none">
                        </div>

                        <button type="submit"
                            class="mt-2 bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg shadow transition">
                            Save Changes
                        </button>
                    </div>
                </form>
            </div>

            <!-- Change Password -->
            <div class="bg-white rounded-2xl shadow-lg p-6">
                <h3 class="text-lg font-semibold mb-4">Change Password</h3>

                <form method="POST" action="#">
                    @csrf
                    @method('PUT')

                    <div class="space-y-4">
                        <div>
                            <label class="block text-sm font-medium">Current Password</label>
                            <input type="password" name="current_password"
                                class="w-full mt-1 px-4 py-2 rounded-lg border border-slate-200 focus:ring-2 focus:ring-blue-400 outline-none">
                        </div>

                        <div>
                            <label class="block text-sm font-medium">New Password</label>
                            <input type="password" name="password"
                                class="w-full mt-1 px-4 py-2 rounded-lg border border-slate-200 focus:ring-2 focus:ring-blue-400 outline-none">
                        </div>

                        <div>
                            <label class="block text-sm font-medium">Confirm New Password</label>
                            <input type="password" name="password_confirmation"
                                class="w-full mt-1 px-4 py-2 rounded-lg border border-slate-200 focus:ring-2 focus:ring-blue-400 outline-none">
                        </div>

                        <button type="submit"
                            class="mt-2 bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg shadow transition">
                            Update Password
                        </button>
                    </div>
                </form>
            </div>

        </div>

    </div>
</div>
@endsection
</body>
</html>