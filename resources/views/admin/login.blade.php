@extends('layouts.app')

@section('title', 'Administrator Sign In - Sridhar Book Store')

@section('content')
<section class="py-20 relative overflow-hidden flex items-center justify-center min-h-[70vh]">
    <!-- Blur Orbs -->
    <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 -z-10 h-[450px] w-[450px] rounded-full bg-indigo-500/10 blur-[130px]"></div>

    <div class="mx-auto w-full max-w-md px-4">
        <!-- Login Card -->
        <div class="glass-panel gradient-border rounded-3xl p-8 shadow-2xl backdrop-blur-lg">

            <!-- Branding Header -->
            <div class="text-center mb-8 flex flex-col gap-2">
                <div class="mx-auto flex h-12 w-12 items-center justify-center rounded-2xl bg-gradient-to-tr from-indigo-500 to-purple-600 shadow-lg shadow-indigo-500/20">
                    <svg class="h-6 w-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                    </svg>
                </div>
                <h2 class="font-heading text-2xl font-bold text-white mt-3">Admin Portal</h2>
                <p class="text-xs text-slate-400">Please sign in to access book store administration panels.</p>
            </div>

            <!-- Credentials Hint Warning Box -->
            <div class="mb-6 rounded-xl border border-indigo-500/20 bg-indigo-500/5 p-3.5 text-xs text-indigo-400">
                <!-- <span class="font-semibold block mb-0.5">Seeded Administrator Accounts</span>
                <p class="font-mono mt-0.5">Email: <strong class="text-slate-200 select-all">admin@bookstore.com</strong></p>
                <p class="font-mono">Password: <strong class="text-slate-200 select-all">password123</strong></p>
            </div> -->

                <!-- Sign In Form -->
                <form action="{{ route('admin.login.submit') }}" method="POST" class="flex flex-col gap-5">
                    @csrf

                    <!-- Email Input -->
                    <div class="flex flex-col gap-1.5">
                        <label for="email" class="text-xs font-bold uppercase tracking-wider text-slate-450">Email Address</label>
                        <div class="relative rounded-xl border border-slate-800 bg-slate-950/80 focus-within:border-indigo-500 transition-colors">
                            <input type="email" id="email" name="email" value="{{ old('email') }}" required placeholder="admin@bookstore.com" class="w-full bg-transparent px-4 py-3 text-sm text-white placeholder-slate-650 outline-none">
                        </div>
                    </div>

                    <!-- Password Input -->
                    <div class="flex flex-col gap-1.5">
                        <label for="password" class="text-xs font-bold uppercase tracking-wider text-slate-450">Password</label>
                        <div class="relative rounded-xl border border-slate-800 bg-slate-950/80 focus-within:border-indigo-500 transition-colors">
                            <input type="password" id="password" name="password" required placeholder="••••••••" class="w-full bg-transparent px-4 py-3 text-sm text-white placeholder-slate-650 outline-none">
                        </div>
                    </div>

                    <!-- Remember me -->
                    <div class="flex items-center justify-between">
                        <label class="inline-flex items-center gap-2.5 text-xs text-slate-400 cursor-pointer">
                            <input type="checkbox" name="remember" class="h-4 w-4 rounded border-slate-800 bg-slate-950 text-indigo-500 focus:ring-0 focus:ring-offset-0">
                            Keep me signed in
                        </label>
                    </div>

                    <!-- Submit Button -->
                    <button type="submit" class="mt-2 rounded-xl bg-gradient-to-r from-indigo-500 to-purple-600 py-3 text-sm font-semibold text-white shadow-lg shadow-indigo-500/20 hover:from-indigo-600 hover:to-purple-700 transition-all duration-200">
                        Sign In to Dashboard
                    </button>
                </form>

            </div>
        </div>
</section>
@endsection