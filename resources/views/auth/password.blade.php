@extends('layouts.auth')

@section('content')
    <div class="rounded-[28px] bg-slate-900/95 p-8 shadow-2xl ring-1 ring-slate-700 backdrop-blur">
        <div class="text-center mb-6">
            <p class="text-sm uppercase tracking-[0.3em] text-slate-400">Clinic Access</p>
            <h2 class="mt-3 text-3xl font-semibold text-slate-100">Welcome back</h2>
            <p class="mt-2 text-sm text-slate-400">Enter the system password to manage patient records.</p>
        </div>
        <form method="POST" action="{{ route('unlock.post') }}" class="space-y-4">
            @csrf
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-2">Password</label>
                <input type="password" name="system_password" placeholder="Enter password" class="w-full rounded-2xl border border-slate-700 bg-slate-800 px-4 py-3 text-base text-slate-100 shadow-sm focus:border-cyan-400 focus:ring-2 focus:ring-cyan-500/20" required autofocus>
            </div>
            <button type="submit" class="w-full rounded-2xl bg-indigo-600 px-4 py-3 text-base font-semibold text-white shadow hover:bg-indigo-700 transition">Unlock System</button>
        </form>
        <p class="mt-5 text-center text-sm text-slate-400">Default password is <strong class="text-slate-100">clinic123</strong></p>
    </div>
@endsection
