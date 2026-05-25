@extends('layouts.app')

@section('content')
    <!-- Header Section -->
    <div class="mb-8">
        <div class="rounded-3xl bg-gradient-to-r from-blue-600 to-blue-800 p-8 shadow-2xl">
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-4xl font-bold text-white mb-2">Welcome to Medical Records</h1>
                    <p class="text-blue-100">Manage patient information and medical records efficiently</p>
                </div>
                <div class="hidden lg:block text-6xl opacity-20">📋</div>
            </div>
        </div>
    </div>

    <!-- Quick Stats Section -->
    <div class="grid gap-6 mb-8 md:grid-cols-2 lg:grid-cols-4">
        <!-- Total Patients Card -->
        <div class="rounded-2xl bg-slate-900 p-6 shadow-md hover:shadow-lg transition-shadow border-l-4 border-blue-500">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-slate-400 font-semibold uppercase tracking-wider">Total Patients</p>
                    <p class="mt-3 text-4xl font-bold text-slate-100">{{ $patients }}</p>
                    <p class="mt-2 text-xs text-slate-500">Active patient records</p>
                </div>
                <div class="text-5xl opacity-20">👥</div>
            </div>
        </div>

        <!-- Medical Records Card -->
        <div class="rounded-2xl bg-slate-900 p-6 shadow-md hover:shadow-lg transition-shadow border-l-4 border-green-500">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-slate-400 font-semibold uppercase tracking-wider">Medical Records</p>
                    <p class="mt-3 text-4xl font-bold text-slate-100">
                        {{ \App\Models\Patient::count() > 0 ? \App\Models\MedicalRecord::count() : 0 }}
                    </p>
                    <p class="mt-2 text-xs text-slate-500">Total records on file</p>
                </div>
                <div class="text-5xl opacity-20">📄</div>
            </div>
        </div>

        <!-- System Status Card -->
        <div class="rounded-2xl bg-slate-900 p-6 shadow-md hover:shadow-lg transition-shadow border-l-4 border-purple-500">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-slate-400 font-semibold uppercase tracking-wider">System Status</p>
                    <p class="mt-3 text-2xl font-bold text-green-400">● Active</p>
                    <p class="mt-2 text-xs text-slate-500">All systems operational</p>
                </div>
                <div class="text-5xl opacity-20">🔒</div>
            </div>
        </div>

        <!-- Quick Actions Card -->
        <div class="rounded-2xl bg-slate-900 p-6 shadow-md hover:shadow-lg transition-shadow border-l-4 border-orange-500">
            <div>
                <p class="text-sm text-slate-400 font-semibold uppercase tracking-wider mb-4">Quick Access</p>
                <div class="space-y-2">
                    <a href="{{ route('patients.create') }}" class="block w-full rounded-lg bg-blue-600 hover:bg-blue-700 text-white py-2 px-3 text-sm font-semibold text-center transition-colors">
                        ➕ New Patient
                    </a>
                    <a href="{{ route('patients.index') }}" class="block w-full rounded-lg bg-slate-700 hover:bg-slate-600 text-slate-100 py-2 px-3 text-sm font-semibold text-center transition-colors">
                        👁️ View Patients
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Content Grid -->
    <div class="grid gap-6 lg:grid-cols-3">
        <!-- Recent Activity / Instructions -->
        <div class="lg:col-span-2">
            <div class="rounded-2xl bg-slate-900 p-6 shadow-md">
                <h2 class="text-xl font-bold text-slate-100 mb-6">📌 Getting Started</h2>
                
                <div class="space-y-4">
                    <div class="flex gap-4 pb-4 border-b border-slate-700">
                        <div class="flex-shrink-0 w-10 h-10 rounded-full bg-blue-900 flex items-center justify-center font-bold text-blue-400">1</div>
                        <div>
                            <h3 class="font-semibold text-slate-100">Register a Patient</h3>
                            <p class="text-sm text-slate-400 mt-1">Click "New Patient" to add a new patient record to the system. Fill in their basic information.</p>
                        </div>
                    </div>

                    <div class="flex gap-4 pb-4 border-b border-slate-700">
                        <div class="flex-shrink-0 w-10 h-10 rounded-full bg-green-900 flex items-center justify-center font-bold text-green-400">2</div>
                        <div>
                            <h3 class="font-semibold text-slate-100">Create Medical Records</h3>
                            <p class="text-sm text-slate-400 mt-1">Open a patient and add medical records. Document visit dates, diagnosis, treatment, and prescriptions.</p>
                        </div>
                    </div>

                    <div class="flex gap-4">
                        <div class="flex-shrink-0 w-10 h-10 rounded-full bg-purple-900 flex items-center justify-center font-bold text-purple-400">3</div>
                        <div>
                            <h3 class="font-semibold text-slate-100">Track History</h3>
                            <p class="text-sm text-slate-400 mt-1">View complete medical history for any patient. All records are chronologically organized.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Features Panel -->
        <div class="rounded-2xl bg-gradient-to-br from-slate-900 to-slate-800 p-6 shadow-md border border-slate-700">
            <h2 class="text-xl font-bold text-slate-100 mb-6">✨ Features</h2>
            
            <ul class="space-y-3">
                <li class="flex items-center gap-3 text-slate-300">
                    <span class="text-lg">✓</span>
                    <span class="text-sm">Patient Management</span>
                </li>
                <li class="flex items-center gap-3 text-slate-300">
                    <span class="text-lg">✓</span>
                    <span class="text-sm">Medical Records</span>
                </li>
                <li class="flex items-center gap-3 text-slate-300">
                    <span class="text-lg">✓</span>
                    <span class="text-sm">Visit History</span>
                </li>
                <li class="flex items-center gap-3 text-slate-300">
                    <span class="text-lg">✓</span>
                    <span class="text-sm">Patient Search</span>
                </li>
                <li class="flex items-center gap-3 text-slate-300">
                    <span class="text-lg">✓</span>
                    <span class="text-sm">Secure Access</span>
                </li>
                <li class="flex items-center gap-3 text-slate-300">
                    <span class="text-lg">✓</span>
                    <span class="text-sm">Data Organization</span>
                </li>
            </ul>

            <div class="mt-6 pt-6 border-t border-slate-700">
                <p class="text-xs text-slate-400 text-center">
                    <strong>Version:</strong> 1.0<br>
                    <strong>Last Updated:</strong> May 24, 2026
                </p>
            </div>
        </div>
    </div>

    <!-- Footer Info -->
    <div class="mt-8 rounded-2xl bg-slate-900 p-6 border border-slate-700">
        <div class="flex items-start gap-4">
            <div class="text-2xl">ℹ️</div>
            <div>
                <h3 class="font-semibold text-slate-100">System Information</h3>
                <p class="text-sm text-slate-400 mt-1">You are currently using the Medical Record System with secure password-based access. Always ensure patient data is kept confidential and secure.</p>
            </div>
        </div>
    </div>
@endsection
