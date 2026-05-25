@extends('layouts.app')

@section('content')
    <div class="space-y-6">
        <!-- Header Card -->
        <div class="rounded-2xl bg-gradient-to-r from-slate-900 to-slate-800 p-8 shadow-lg border border-slate-700">
            <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
                <div>
                    <p class="text-xs uppercase tracking-widest text-indigo-400 font-semibold">👤 Patient Profile</p>
                    <h1 class="mt-2 text-4xl font-bold text-slate-100">{{ $patient->full_name }}</h1>
                    <p class="mt-2 text-sm text-slate-300">
                        <span class="inline-block bg-slate-800 text-indigo-300 px-3 py-1 rounded-full font-mono font-semibold border border-slate-700">
                            ID: {{ $patient->patient_id }}
                        </span>
                    </p>
                </div>
                <a href="{{ route('medical_records.create', $patient) }}" class="inline-flex items-center justify-center gap-2 rounded-full bg-gradient-to-r from-indigo-600 to-purple-600 px-6 py-3 text-sm font-semibold text-white shadow-lg hover:shadow-xl hover:scale-105 transition-all duration-200">
                    ➕ Add Medical Record
                </a>
            </div>
        </div>

        <!-- Patient Details Grid -->
        <div class="grid gap-4 lg:grid-cols-3">
            <!-- Full Name -->
            <div class="rounded-xl bg-slate-900 p-6 shadow-md border border-slate-700">
                <p class="text-xs uppercase tracking-widest text-blue-400 font-semibold">Full Name</p>
                <p class="mt-3 text-xl font-bold text-slate-100">{{ $patient->full_name }}</p>
            </div>

            <!-- Age -->
            <div class="rounded-xl bg-slate-900 p-6 shadow-md border border-slate-700">
                <p class="text-xs uppercase tracking-widest text-purple-400 font-semibold">Age</p>
                <p class="mt-3 text-3xl font-bold text-slate-100">{{ $patient->age }}</p>
            </div>

            <!-- Sex -->
            <div class="rounded-xl bg-slate-900 p-6 shadow-md border border-slate-700">
                <p class="text-xs uppercase tracking-widest text-pink-400 font-semibold">Sex</p>
                <p class="mt-3 text-xl font-bold text-slate-100">{{ $patient->sex }}</p>
            </div>
        </div>

        <!-- Contact & Address & Blood Type -->
        <div class="grid gap-4 lg:grid-cols-3">
            <!-- Contact Number -->
            <div class="rounded-xl bg-slate-900 p-6 shadow-md border border-slate-700">
                <p class="text-xs uppercase tracking-widest text-green-400 font-semibold">Contact Number</p>
                <p class="mt-3 text-lg font-mono text-slate-100">{{ $patient->contact_number }}</p>
            </div>

            <!-- Address -->
            <div class="rounded-xl bg-slate-900 p-6 shadow-md border border-slate-700">
                <p class="text-xs uppercase tracking-widest text-emerald-400 font-semibold">Address</p>
                <p class="mt-3 text-base text-slate-200">{{ $patient->address }}</p>
            </div>

            <!-- Blood Type -->
            <div class="rounded-xl bg-slate-900 p-6 shadow-md border border-slate-700">
                <p class="text-xs uppercase tracking-widest text-red-400 font-semibold">🩸 Blood Type</p>
                <p class="mt-3 text-2xl font-bold text-slate-100">{{ $patient->blood_type ?: 'N/A' }}</p>
            </div>
        </div>

        <!-- Allergies -->
        <div class="rounded-xl bg-slate-900 p-6 shadow-md border border-slate-700">
            <p class="text-xs uppercase tracking-widest text-orange-400 font-semibold">Allergies</p>
            <p class="mt-3 text-base text-slate-200">{{ $patient->allergies ?: 'No allergies recorded' }}</p>
        </div>

        <!-- Medical Records Section -->
        <div class="rounded-2xl bg-slate-950 shadow-lg border border-slate-700 overflow-hidden">
            <div class="bg-gradient-to-r from-slate-900 to-slate-800 px-8 py-6 border-b border-slate-700">
                <p class="text-xs uppercase tracking-widest text-indigo-400 font-semibold">📋 Medical History</p>
                <h2 class="mt-2 text-2xl font-bold text-slate-100">Visit Records</h2>
                <p class="mt-1 text-sm text-slate-400">Total: <span class="font-semibold text-indigo-300">{{ $medicalRecords->count() }}</span> record(s)</p>
            </div>

            <div class="overflow-x-auto">
                @forelse($medicalRecords as $mr)
                    <div class="border-b border-slate-700 last:border-b-0 hover:bg-slate-800 transition-colors group p-6">
                        <div class="grid gap-4 md:grid-cols-3">
                            <!-- Date & Diagnosis -->
                            <div>
                                <p class="text-xs uppercase tracking-widest text-slate-500 font-semibold">Visit Date</p>
                                <p class="mt-2 text-base font-semibold text-slate-100">{{ $mr->visit_date }}</p>
                                <p class="mt-3 text-xs uppercase tracking-widest text-slate-500 font-semibold">Diagnosis</p>
                                <p class="mt-2 text-sm text-slate-300">{{ $mr->diagnosis }}</p>
                            </div>

                            <!-- Treatment & Prescription -->
                            <div>
                                <p class="text-xs uppercase tracking-widest text-slate-500 font-semibold">Treatment</p>
                                <p class="mt-2 text-sm text-slate-300">{{ $mr->treatment }}</p>
                                <p class="mt-3 text-xs uppercase tracking-widest text-slate-500 font-semibold">Prescription</p>
                                <p class="mt-2 text-sm text-slate-300">{{ $mr->prescription }}</p>
                            </div>

                            <!-- Doctor Notes & Actions -->
                            <div>
                                <p class="text-xs uppercase tracking-widest text-slate-500 font-semibold">Doctor Notes</p>
                                <p class="mt-2 text-sm text-slate-300">{{ $mr->doctor_notes }}</p>
                                <div class="mt-4 flex flex-wrap gap-2 opacity-0 group-hover:opacity-100 transition-opacity duration-200">
                                    <a href="{{ route('medical_records.edit', [$patient, $mr]) }}" class="inline-flex items-center gap-2 rounded-full bg-amber-600 text-white px-4 py-2 text-xs font-semibold hover:bg-amber-700 transition-colors">
                                        ✏️ Edit
                                    </a>
                                    <form id="del-mr-{{ $mr->id }}" action="{{ route('medical_records.destroy', [$patient, $mr]) }}" method="POST" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="button" onclick="confirmDelete('del-mr-{{ $mr->id }}')" class="inline-flex items-center gap-2 rounded-full bg-red-700 text-white px-4 py-2 text-xs font-semibold hover:bg-red-800 transition-colors">
                                            🗑️ Delete
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="p-12 text-center">
                        <p class="text-5xl mb-4">📭</p>
                        <p class="text-lg font-semibold text-slate-100">No Medical Records Yet</p>
                        <p class="mt-2 text-slate-400">Start tracking patient visits by adding the first medical record</p>
                        <a href="{{ route('medical_records.create', $patient) }}" class="mt-4 inline-flex items-center gap-2 rounded-full bg-indigo-600 text-white px-6 py-2 font-semibold hover:bg-indigo-700 transition-colors">
                            ➕ Add First Record
                        </a>
                    </div>
                @endforelse
            </div>
        </div>
    </div>
@endsection
