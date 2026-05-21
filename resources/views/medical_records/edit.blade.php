@extends('layouts.app')

@section('content')
    <div class="space-y-6">
        <div class="rounded-[28px] bg-slate-900 p-6 shadow-lg ring-1 ring-slate-700">
                <p class="text-sm uppercase tracking-[0.2em] text-slate-400">Update record</p>
                <h1 class="mt-2 text-3xl font-semibold text-slate-100">Edit medical record</h1>
                <p class="mt-1 text-sm text-slate-400">Adjust the diagnosis, treatment, or notes for this visit.</p>

        <form method="POST" action="{{ route('medical_records.update', [$patient, $medical_record]) }}" class="rounded-[28px] bg-slate-900 p-6 shadow-lg ring-1 ring-slate-700">
            @csrf
            @method('PUT')
            <div class="grid gap-4 lg:grid-cols-2">
                <label class="space-y-2">
                    <span class="text-sm font-medium text-slate-400">Visit date</span>
                    <input type="date" name="visit_date" value="{{ old('visit_date', $medical_record->visit_date) }}" class="w-full rounded-2xl border border-slate-700 bg-slate-800 px-4 py-3 text-slate-100 focus:border-cyan-400 focus:ring-2 focus:ring-cyan-500/20" />
                </label>
                <label class="space-y-2">
                    <span class="text-sm font-medium text-slate-400">Diagnosis</span>
                    <input name="diagnosis" value="{{ old('diagnosis', $medical_record->diagnosis) }}" placeholder="Diagnosis" class="w-full rounded-2xl border border-slate-700 bg-slate-800 px-4 py-3 text-slate-100 focus:border-cyan-400 focus:ring-2 focus:ring-cyan-500/20" />
                </label>
                <label class="space-y-2 lg:col-span-2">
                    <span class="text-sm font-medium text-slate-400">Treatment</span>
                    <textarea name="treatment" placeholder="Treatment" class="w-full rounded-2xl border border-slate-700 bg-slate-800 px-4 py-3 text-slate-100 focus:border-cyan-400 focus:ring-2 focus:ring-cyan-500/20" rows="4">{{ old('treatment', $medical_record->treatment) }}</textarea>
                </label>
                <label class="space-y-2 lg:col-span-2">
                    <span class="text-sm font-medium text-slate-400">Prescription</span>
                    <textarea name="prescription" placeholder="Prescription" class="w-full rounded-2xl border border-slate-700 bg-slate-800 px-4 py-3 text-slate-100 focus:border-cyan-400 focus:ring-2 focus:ring-cyan-500/20" rows="4">{{ old('prescription', $medical_record->prescription) }}</textarea>
                </label>
                <label class="space-y-2 lg:col-span-2">
                    <span class="text-sm font-medium text-slate-400">Doctor notes</span>
                    <textarea name="doctor_notes" placeholder="Doctor notes" class="w-full rounded-2xl border border-slate-700 bg-slate-800 px-4 py-3 text-slate-100 focus:border-cyan-400 focus:ring-2 focus:ring-cyan-500/20" rows="4">{{ old('doctor_notes', $medical_record->doctor_notes) }}</textarea>
                </label>
            </div>
            <div class="mt-6 flex justify-end">
                <button class="rounded-full bg-indigo-600 px-6 py-3 text-sm font-semibold text-white shadow hover:bg-indigo-700 transition">Update record</button>
            </div>
        </form>
    </div>
@endsection
