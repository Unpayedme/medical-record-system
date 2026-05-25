@extends('layouts.app')

@section('content')
    <div class="space-y-6">
        <div class="rounded-[28px] bg-slate-900 p-6 shadow-lg ring-1 ring-slate-700">
            <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <p class="text-sm uppercase tracking-[0.2em] text-slate-400">Add patient</p>
                    <h1 class="mt-2 text-3xl font-semibold text-slate-100">New patient record</h1>
                </div>
            </div>
        </div>

        <form method="POST" action="{{ route('patients.store') }}" class="rounded-[28px] bg-slate-900 p-6 shadow-lg ring-1 ring-slate-700">
            @csrf
            <div class="grid gap-4 lg:grid-cols-2">
                <label class="space-y-2">
                    <span class="text-sm font-medium text-slate-400">Full name</span>
                    <input name="full_name" value="{{ old('full_name') }}" placeholder="John Doe" class="w-full rounded-2xl border border-slate-700 bg-slate-800 px-4 py-3 text-slate-100 focus:border-cyan-400 focus:ring-2 focus:ring-cyan-500/20" />
                </label>
                <label class="space-y-2">
                    <span class="text-sm font-medium text-slate-400">Age</span>
                    <input name="age" value="{{ old('age') }}" placeholder="35" class="w-full rounded-2xl border border-slate-700 bg-slate-800 px-4 py-3 text-slate-100 focus:border-cyan-400 focus:ring-2 focus:ring-cyan-500/20" />
                </label>
                <label class="space-y-2">
                    <span class="text-sm font-medium text-slate-400">Sex</span>
                    <select name="sex" class="w-full rounded-2xl border border-slate-700 bg-slate-800 px-4 py-3 text-slate-100 focus:border-cyan-400 focus:ring-2 focus:ring-cyan-500/20">
                        <option value="">Select sex</option>
                        <option value="Male">Male</option>
                        <option value="Female">Female</option>
                        <option value="Other">Other</option>
                    </select>
                </label>
                <label class="space-y-2">
                    <span class="text-sm font-medium text-slate-400">Contact number</span>
                    <input name="contact_number" value="{{ old('contact_number') }}" placeholder="0917-123-4567" class="w-full rounded-2xl border border-slate-700 bg-slate-800 px-4 py-3 text-slate-100 focus:border-cyan-400 focus:ring-2 focus:ring-cyan-500/20" />
                </label>
                <label class="space-y-2">
                    <span class="text-sm font-medium text-slate-400">Blood Type</span>
                    <input name="blood_type" value="{{ old('blood_type') }}" placeholder="O+, O-, A+, A-, B+, B-, AB+, AB-" class="w-full rounded-2xl border border-slate-700 bg-slate-800 px-4 py-3 text-slate-100 focus:border-cyan-400 focus:ring-2 focus:ring-cyan-500/20" />
                </label>
                <label class="space-y-2 lg:col-span-2">
                    <span class="text-sm font-medium text-slate-400">Address</span>
                    <input name="address" value="{{ old('address') }}" placeholder="123 Clinic Street" class="w-full rounded-2xl border border-slate-700 bg-slate-800 px-4 py-3 text-slate-100 focus:border-cyan-400 focus:ring-2 focus:ring-cyan-500/20" />
                </label>
                <label class="space-y-2 lg:col-span-2">
                    <span class="text-sm font-medium text-slate-400">Allergies</span>
                    <textarea name="allergies" placeholder="List allergies" class="w-full rounded-2xl border border-slate-700 bg-slate-800 px-4 py-3 text-slate-100 focus:border-cyan-400 focus:ring-2 focus:ring-cyan-500/20" rows="4">{{ old('allergies') }}</textarea>
                </label>
            </div>
            <div class="mt-6 flex justify-end">
                <button class="rounded-full bg-indigo-600 px-6 py-3 text-sm font-semibold text-white shadow hover:bg-indigo-700 transition">Save patient</button>
            </div>
        </form>
    </div>
@endsection
