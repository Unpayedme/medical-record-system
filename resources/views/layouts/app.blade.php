<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Medical Records</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-950 text-slate-100">
<div class="min-h-screen flex flex-col md:flex-row">
    <aside class="w-full md:w-72 bg-slate-950 text-slate-100 shadow-sm">
        <div class="px-6 py-8 border-b border-slate-800">
            <h1 class="text-2xl font-semibold">Clinic Records</h1>
            <p class="text-sm text-slate-400 mt-1">Simple medical record system</p>
        </div>
        <nav class="px-6 py-6 space-y-2">
            <a href="{{ route('dashboard') }}" class="block rounded-xl px-4 py-3 text-sm font-medium hover:bg-slate-800 {{ request()->routeIs('dashboard') ? 'bg-slate-800' : 'bg-slate-900' }}">Dashboard</a>
            <a href="{{ route('patients.index') }}" class="block rounded-xl px-4 py-3 text-sm font-medium hover:bg-slate-800 {{ request()->routeIs('patients.*') ? 'bg-slate-800' : 'bg-slate-900' }}">Patients</a>
        </nav>
    </aside>

    <main class="flex-1 p-6 md:p-8">
        <div class="flex flex-col gap-4 max-w-7xl mx-auto">
            <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                <div>
                    <h2 class="text-2xl font-semibold">{{ isset($pageTitle) ? $pageTitle : 'Medical Record Dashboard' }}</h2>
                    <p class="text-sm text-slate-500">Manage patients and their medical history.</p>
                </div>
                @if(session('unlocked'))
                    <form method="POST" action="{{ route('logout') }}" class="self-start md:self-center">
                        @csrf
                        <button class="inline-flex items-center justify-center rounded-full bg-red-600 px-5 py-2 text-sm font-semibold text-white shadow hover:bg-red-700 transition">Logout</button>
                    </form>
                @endif
            </div>

            @if(session('success'))
                <div 
                    id="success-alert"
                    class="rounded-2xl bg-emerald-950/80 border border-emerald-600 p-4 text-emerald-100"
                >
                    {{ session('success') }}
                </div>

                <script>
                    setTimeout(() => {
                        const alert = document.getElementById('success-alert');

                        if (alert) {
                            alert.style.transition = 'opacity 0.5s ease';
                            alert.style.opacity = '0';

                            setTimeout(() => {
                                alert.remove();
                            }, 2000);
                        }
                    }, 3000); // 3 seconds
                </script>
            @endif
            @if($errors->any())
                <div class="rounded-2xl bg-rose-950/80 border border-rose-600 p-4 text-rose-100">
                    <ul class="list-disc pl-5 space-y-1">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @yield('content')
        </div>
    </main>
</div>
<script>
    function confirmDelete(formId, message = 'Are you sure?') {
        if (confirm(message)) {
            document.getElementById(formId).submit();
        }
    }
</script>
</body>
</html>
