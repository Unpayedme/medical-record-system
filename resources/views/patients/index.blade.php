@extends('layouts.app')

@section('content')
    <div class="space-y-6">
        <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
            <div>
                <p class="text-sm uppercase tracking-[0.25em] text-slate-500">Patient records</p>
                <h1 class="mt-2 text-3xl font-semibold text-slate-100">Patients</h1>
            </div>
            <a href="{{ route('patients.create') }}" class="inline-flex items-center justify-center rounded-full bg-slate-900 px-5 py-3 text-sm font-semibold text-white shadow hover:bg-slate-800 transition">Add patient</a>
        </div>

        <div class="rounded-[28px] bg-slate-900 p-5 shadow-lg ring-1 ring-slate-700">
            <form method="GET" class="grid gap-3 lg:grid-cols-[1.5fr_1fr_auto]">
                <input name="q" value="{{ request('q') }}" placeholder="Search by name" class="w-full rounded-2xl border border-slate-700 bg-slate-800 px-4 py-3 text-slate-100 outline-none focus:border-cyan-400" />
                <input name="patient_id" value="{{ request('patient_id') }}" placeholder="Search by patient ID" class="w-full rounded-2xl border border-slate-700 bg-slate-800 px-4 py-3 text-slate-100 outline-none focus:border-cyan-400" />
                <button class="rounded-2xl bg-slate-900 px-5 py-3 text-sm font-semibold text-white hover:bg-slate-800 transition">Search</button>
            </form>
        </div>

        <div class="overflow-hidden rounded-[32px] border border-slate-800 bg-slate-950 shadow-lg">
            <table class="min-w-full border-separate border-spacing-0">
                <thead class="bg-slate-900 text-slate-300">
                    <tr>
                        <th class="px-5 py-4 text-left text-sm font-semibold">Patient ID</th>
                        <th class="px-5 py-4 text-left text-sm font-semibold">Full name</th>
                        <th class="px-5 py-4 text-left text-sm font-semibold">Age</th>
                        <th class="px-5 py-4 text-left text-sm font-semibold">Contact</th>
                        <th class="px-5 py-4 text-left text-sm font-semibold">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($patients as $p)
                        <tr class="border-t border-slate-800 hover:bg-slate-800">
                            <td class="px-5 py-4 text-sm text-slate-100">{{ $p->patient_id }}</td>
                            <td class="px-5 py-4 text-sm text-slate-100">{{ $p->full_name }}</td>
                            <td class="px-5 py-4 text-sm text-slate-100">{{ $p->age }}</td>
                            <td class="px-5 py-4 text-sm text-slate-100">{{ $p->contact_number }}</td>
                            <td class="px-5 py-4 text-sm text-slate-100">
                                <div class="flex flex-wrap gap-2">
                                    <a href="{{ route('patients.show', $p) }}" class="rounded-full bg-slate-800 px-3 py-1 text-slate-100 hover:bg-slate-700 transition">View</a>
                                    <a href="{{ route('patients.edit', $p) }}" class="rounded-full bg-slate-800 px-3 py-1 text-slate-100 hover:bg-slate-700 transition">Edit</a>
                                    <form id="delete-{{ $p->id }}" action="{{ route('patients.destroy', $p) }}" method="POST" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="button" onclick="confirmDelete('delete-{{ $p->id }}')" class="rounded-full bg-slate-800 px-3 py-1 text-slate-100 hover:bg-slate-700 transition">Delete</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-5 py-8 text-center text-sm text-slate-500">No patients found. Add your first patient record.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-2">{{ $patients->links() }}</div>
    </div>
@endsection
