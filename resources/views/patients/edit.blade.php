@extends('layouts.app')

@section('content')
    <div class="space-y-6">
        <div class="rounded-[28px] bg-slate-900 p-6 shadow-lg ring-1 ring-slate-700">
            <p class="text-sm uppercase tracking-[0.2em] text-slate-400">Update patient</p>
            <h1 class="mt-2 text-3xl font-semibold text-slate-100">Edit {{ $patient->full_name }}</h1>
        </div>

        <form method="POST" action="{{ route('patients.update', $patient) }}" class="rounded-[28px] bg-slate-900 p-6 shadow-lg ring-1 ring-slate-700">
            @csrf
            @method('PUT')
            <div class="grid gap-4 lg:grid-cols-2">
                <label class="space-y-2">
                    <span class="text-sm font-medium text-slate-400">Full name</span>
                    <input name="full_name" value="{{ old('full_name', $patient->full_name) }}" placeholder="John Doe" class="w-full rounded-2xl border border-slate-700 bg-slate-800 px-4 py-3 text-slate-100 focus:border-cyan-400 focus:ring-2 focus:ring-cyan-500/20" />
                </label>
                <label class="space-y-2">
                    <span class="text-sm font-medium text-slate-400">Age</span>
                    <input name="age" value="{{ old('age', $patient->age) }}" placeholder="35" class="w-full rounded-2xl border border-slate-700 bg-slate-800 px-4 py-3 text-slate-100 focus:border-cyan-400 focus:ring-2 focus:ring-cyan-500/20" />
                </label>
                <label class="space-y-2">
                    <span class="text-sm font-medium text-slate-400">Sex</span>
                    <select name="sex" class="w-full rounded-2xl border border-slate-700 bg-slate-800 px-4 py-3 text-slate-100 focus:border-cyan-400 focus:ring-2 focus:ring-cyan-500/20">
                        <option value="">Select sex</option>
                        <option value="Male" {{ $patient->sex=='Male'? 'selected' : '' }}>Male</option>
                        <option value="Female" {{ $patient->sex=='Female'? 'selected' : '' }}>Female</option>
                        <option value="Other" {{ $patient->sex=='Other'? 'selected' : '' }}>Other</option>
                    </select>
                </label>
                <label class="space-y-2">
                    <span class="text-sm font-medium text-slate-400">Contact number</span>
                    <input name="contact_number" value="{{ old('contact_number', $patient->contact_number) }}" placeholder="0917-123-4567" class="w-full rounded-2xl border border-slate-700 bg-slate-800 px-4 py-3 text-slate-100 focus:border-cyan-400 focus:ring-2 focus:ring-cyan-500/20" />
                </label>
                <label class="space-y-2">
                    <span class="text-sm font-medium text-slate-400">Blood Type</span>
                    <input name="blood_type" value="{{ old('blood_type', $patient->blood_type) }}" placeholder="O+, O-, A+, A-, B+, B-, AB+, AB-" class="w-full rounded-2xl border border-slate-700 bg-slate-800 px-4 py-3 text-slate-100 focus:border-cyan-400 focus:ring-2 focus:ring-cyan-500/20" />
                </label>
                <label class="space-y-2 lg:col-span-2">
                    <span class="text-sm font-medium text-slate-400">Address</span>
                    <input name="address" value="{{ old('address', $patient->address) }}" placeholder="123 Clinic Street" class="w-full rounded-2xl border border-slate-700 bg-slate-800 px-4 py-3 text-slate-100 focus:border-cyan-400 focus:ring-2 focus:ring-cyan-500/20" />
                </label>
                <label class="space-y-2 lg:col-span-2">
                    <span class="text-sm font-medium text-slate-400">Allergies</span>
                    <textarea name="allergies" placeholder="List allergies" class="w-full rounded-2xl border border-slate-700 bg-slate-800 px-4 py-3 text-slate-100 focus:border-cyan-400 focus:ring-2 focus:ring-cyan-500/20" rows="4">{{ old('allergies', $patient->allergies) }}</textarea>
                </label>
            </div>
            <div class="mt-6 flex justify-end">
                <button class="rounded-full bg-indigo-600 px-6 py-3 text-sm font-semibold text-white shadow hover:bg-indigo-700 transition">Update patient</button>
            </div>
        </form>
    </div>
@endsection
