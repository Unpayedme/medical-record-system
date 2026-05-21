@extends('layouts.app')

@section('content')
    <div class="grid gap-6">
        <div class="rounded-[28px] bg-slate-900 p-6 shadow-lg ring-1 ring-slate-700">
            <div class="flex items-center justify-between gap-4">
                <div>
                    <p class="text-sm font-semibold uppercase tracking-[0.2em] text-slate-500">Overview</p>
                    <h1 class="mt-3 text-3xl font-semibold text-slate-100">Dashboard</h1>
                </div>
                <div class="rounded-full bg-slate-800 px-4 py-2 text-sm text-slate-300">Clinic Mode</div>
            </div>
        </div>

        <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
            <div class="rounded-[28px] bg-gradient-to-br from-slate-700 to-slate-800 p-6 text-white shadow-xl">
                <p class="text-sm uppercase tracking-[0.2em] opacity-80">Patients</p>
                <p class="mt-4 text-4xl font-semibold">{{ $patients }}</p>
                <p class="mt-2 text-sm opacity-80">Total active patient records</p>
            </div>
            <div class="rounded-[28px] bg-slate-900 p-6 shadow-lg ring-1 ring-slate-700">
                <p class="text-sm uppercase tracking-[0.2em] text-slate-400">Quick action</p>
                <a href="{{ route('patients.create') }}" class="mt-4 inline-flex items-center justify-center rounded-full bg-cyan-500 px-4 py-2 text-sm font-semibold text-slate-950 hover:bg-cyan-400 transition">Add new patient</a>
            </div>
        </div>
    </div>
@endsection
