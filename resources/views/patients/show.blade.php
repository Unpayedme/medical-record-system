@extends('layouts.app')

@section('content')
    <div class="space-y-6 h-screen flex flex-col">
        <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
            <div class="rounded-[28px] bg-slate-900 p-6 pr-[150px] shadow-lg ring-1 ring-slate-700 flex-2 h-full">
                <div class="flex flex-row gap-4 lg:flex-col lg:items-center lg:justify-between h-full">
                    <div class="flex flex-col gap-1 h-full flex-1">
                        <p class="text-sm uppercase tracking-[0.2em] text-slate-500">Patient profile</p>
                        <h1 class="mt-2 text-3xl font-semibold text-slate-100">{{ $patient->full_name }}</h1>
                        <p class="mt-1 text-sm text-slate-400">Patient ID: <span class="font-medium text-slate-200">{{ $patient->patient_id }}</span></p>
                    </div>
                    <a href="{{ route('medical_records.create', $patient) }}" class="inline-flex items-center justify-center rounded-full bg-indigo-600 px-5 py-3 text-sm font-semibold text-white shadow hover:bg-indigo-700 transition">Add medical record</a>
                </div>  
            </div>

            <div class="grid gap-4 lg:grid-cols-1 flex-1">
                <div class="rounded-[28px] bg-slate-900 p-6 shadow-lg ring-1 ring-slate-700">
                    <h2 class="text-lg font-semibold text-slate-100 mb-4">Patient details</h2>
                    <dl class="grid gap-4 sm:grid-cols-2">
                        <div class="rounded-2xl bg-slate-950 p-4">
                            <dt class="text-xs uppercase tracking-[0.2em] text-slate-400">Age</dt>
                            <dd class="mt-2 text-sm font-medium text-slate-100">{{ $patient->age }}</dd>
                        </div>
                        <div class="rounded-2xl bg-slate-950 p-4">
                            <dt class="text-xs uppercase tracking-[0.2em] text-slate-400">Sex</dt>
                            <dd class="mt-2 text-sm font-medium text-slate-100">{{ $patient->sex }}</dd>
                        </div>
                        <div class="rounded-2xl bg-slate-950 p-4 sm:col-span-2">
                            <dt class="text-xs uppercase tracking-[0.2em] text-slate-400">Address</dt>
                            <dd class="mt-2 text-sm font-medium text-slate-100">{{ $patient->address }}</dd>
                        </div>
                        <div class="rounded-2xl bg-slate-950 p-4 sm:col-span-2">
                            <dt class="text-xs uppercase tracking-[0.2em] text-slate-400">Contact</dt>
                            <dd class="mt-2 text-sm font-medium text-slate-100">{{ $patient->contact_number }}</dd>
                        </div>
                        <div class="rounded-2xl bg-slate-950 p-4 sm:col-span-2">
                            <dt class="text-xs uppercase tracking-[0.2em] text-slate-400">Allergies</dt>
                            <dd class="mt-2 text-sm font-medium text-slate-100">{{ $patient->allergies ?: 'No allergies recorded' }}</dd>
                        </div>
                    </dl>
                </div>
            </div>
        </div>
        

        <div class="rounded-[32px] bg-slate-950 p-6 shadow-lg ring-1 ring-slate-700 overflow-auto">
            <div class="flex items-center justify-between mb-5">
                <div>
                    <p class="text-sm uppercase tracking-[0.2em] text-slate-400">Medical history</p>
                    <h2 class="mt-2 text-xl font-semibold text-slate-100">Records</h2>
                </div>
            </div>
            <div class="overflow-x-auto">
                <table class="min-w-full text-left text-sm text-slate-200">
                    <thead class="border-b border-slate-700 text-slate-400">
                        <tr>
                            <th class="px-4 py-3">Date</th>
                            <th class="px-4 py-3">Diagnosis</th>
                            <th class="px-4 py-3">Treatment</th>
                            <th class="px-4 py-3">Prescription</th>
                            <th class="px-4 py-3">Doctor notes</th>
                            <th class="px-4 py-3">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200">
                        @forelse($medicalRecords as $mr)
                            <tr class="hover:bg-slate-800">
                                <td class="px-4 py-4">{{ $mr->visit_date }}</td>
                                <td class="px-4 py-4">{{ $mr->diagnosis }}</td>
                                <td class="px-4 py-4">{{ $mr->treatment }}</td>
                                <td class="px-4 py-4">{{ $mr->prescription }}</td>
                                <td class="px-4 py-4">{{ $mr->doctor_notes }}</td>
                                <td class="px-4 py-4">
                                    <div class="flex flex-wrap gap-2">
                                        <a href="{{ route('medical_records.edit', [$patient, $mr]) }}" class="rounded-full bg-slate-800 px-3 py-1 text-slate-100 hover:bg-slate-700 transition">Edit</a>
                                        <form id="del-mr-{{ $mr->id }}" action="{{ route('medical_records.destroy', [$patient, $mr]) }}" method="POST" class="inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="button" onclick="confirmDelete('del-mr-{{ $mr->id }}')" class="rounded-full bg-slate-800 px-3 py-1 text-slate-100 hover:bg-slate-700 transition">Delete</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-4 py-8 text-center text-sm text-slate-500">No medical records yet. Add one to begin tracking history.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
