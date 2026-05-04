@extends('layouts.app')

@section('content')
<div class="fixed inset-0 flex items-center justify-center bg-gray-100 px-4 sm:px-6 lg:px-8 z-50">
    <div class="w-full max-w-md">
        <div class="bg-white py-8 px-6 shadow-xl rounded-2xl border border-gray-100">
            <div class="mb-8">
                <h2 class="text-center text-3xl font-extrabold text-gray-900 tracking-tight">
                    Sign In
                </h2>
            </div>

            <form method="POST" action="{{ route('login') }}" class="space-y-5">
                @csrf

                <div>
                    <label for="email" class="block text-sm font-semibold text-gray-700">
                        Email Address
                    </label>
                    <div class="mt-1">
                        <input id="email" name="email" type="email" value="{{ old('email') }}" autofocus
                               class="block w-full px-4 py-2 border @error('email') border-red-500 @else border-gray-300 @enderror rounded-xl shadow-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm transition-all">
                    </div>
                    @error('email')
                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="password" class="block text-sm font-semibold text-gray-700">
                        Password
                    </label>
                    <div class="mt-1">
                        <input id="password" name="password" type="password"
                               class="block w-full px-4 py-2 border @error('password') border-red-500 @else border-gray-300 @enderror rounded-xl shadow-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm transition-all">
                    </div>
                    @error('password')
                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="pt-2">
                    <button type="submit" class="w-full flex justify-center py-2.5 px-4 border border-transparent rounded-xl shadow-md text-sm font-bold text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 transition duration-150">
                        Login
                    </button>
                </div>
            </form>

            <div class="mt-8 pt-6 border-t border-gray-100">
                <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-3">Demo Accounts</p>
                <div class="grid grid-cols-1 gap-2">
                    <div class="text-xs p-2.5 bg-gray-50 rounded-xl border border-gray-100 flex justify-between items-center group cursor-pointer hover:bg-indigo-50 hover:border-indigo-200 transition-all" onclick="fillLogin('john@example.com')">
                        <span class="text-gray-600 group-hover:text-indigo-700 font-medium">john@example.com</span>
                        <span class="text-[10px] text-gray-400 font-mono">password</span>
                    </div>
                    <div class="text-xs p-2.5 bg-gray-50 rounded-xl border border-gray-100 flex justify-between items-center group cursor-pointer hover:bg-indigo-50 hover:border-indigo-200 transition-all" onclick="fillLogin('jane@example.com')">
                        <span class="text-gray-600 group-hover:text-indigo-700 font-medium">jane@example.com</span>
                        <span class="text-[10px] text-gray-400 font-mono">password</span>
                    </div>
                </div>
            </div>
        </div>
        <p class="mt-6 text-center text-xs text-gray-400">
            &copy; {{ date('Y') }} {{ config('app.name') }}. All rights reserved.
        </p>
    </div>
</div>

<script>
    function fillLogin(email) {
        document.getElementById('email').value = email;
        document.getElementById('password').value = 'password';
    }
</script>
@endsection
