<!DOCTYPE html>
<html class="light" lang="en"><head>
<meta charset="utf-8"/>
<meta content="width=device-width, initial-scale=1.0" name="viewport"/>
<title>Dashboard - EXCELLENT EDUCATION POINT</title>
<script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
<link href="https://fonts.googleapis.com/css2?family=Lexend:wght@300;400;500;600;700&amp;display=swap" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"/>
<script id="tailwind-config">
        tailwind.config = {
            darkMode: "class",
            theme: {
                extend: {
                    colors: {
                        "primary": "#2563eb",
                        "background-light": "#f8fafc",
                        "background-dark": "#0f172a",
                    },
                    fontFamily: {
                        "display": ["Lexend", "sans-serif"]
                    },
                    borderRadius: {
                        "DEFAULT": "0.5rem",
                        "lg": "1rem",
                        "xl": "1.25rem",
                        "2xl": "1.5rem",
                        "full": "9999px"
                    },
                },
            },
        }
    </script>
<style>
        body {
            min-height: 100dvh;
        }
        .material-symbols-outlined {
            font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
        }
        .nav-active .material-symbols-outlined {
            font-variation-settings: 'FILL' 1, 'wght' 400, 'GRAD' 0, 'opsz' 24;
        }
    </style>
<style>
    body {
      min-height: max(884px, 100dvh);
    }
  </style>
  </head>
<body class="bg-background-light dark:bg-background-dark font-display text-slate-900 dark:text-slate-100">
<div class="relative flex min-h-screen w-full flex-col overflow-x-hidden">
<header class="flex items-center bg-white dark:bg-slate-900 px-4 py-4 justify-between border-b border-slate-200 dark:border-slate-800 sticky top-0 z-10">
<div class="flex items-center gap-3">
<div class="flex h-10 w-10 items-center justify-center rounded-xl bg-primary text-white shadow-lg shadow-primary/20">
<span class="material-symbols-outlined">school</span>
</div>
<div>
<h1 class="text-sm font-bold leading-tight tracking-tight uppercase">EXCELLENT EDUCATION POINT</h1>
<p class="text-[10px] text-slate-500 dark:text-slate-400 font-semibold tracking-wider">ADMINISTRATOR PORTAL</p>
</div>
</div>
<div class="flex items-center gap-2">
<button class="flex h-10 w-10 items-center justify-center rounded-full bg-slate-50 dark:bg-slate-800 text-slate-600 dark:text-slate-300">
<span class="material-symbols-outlined">notifications</span>
</button>
<div class="h-10 w-10 rounded-full overflow-hidden border-2 border-primary/20">
<img alt="Admin Profile" src="https://lh3.googleusercontent.com/aida-public/AB6AXuCPbTksPo_CIsmW-b9Ax-AlgU5vebg7CM7C5XL_zrS0DLZyMvafbFPW4H_vxZOjr-3r7oZnskQNJP73F1twRv48h9XyQAvFS3RQvHj9-8cJ6Rp4Gqt4PC--bf6BRC1W4HcNo_ZOX2GbFTD59lMeRx7XVCZtloag9bzAPrbo-ijnjlBgpRIHyR1bknWW48N134T_a4dkCDzqvztJGdhJvx9ljxMR5oB8y3dpGppMq3Ir34WbQrA_1JEbGwJqSHN0cTYTrQHPsfKz3pt3"/>
</div>
</div>
</header>
<main class="flex-1 pb-24">
<div class="p-4 pt-6">
<h2 class="text-2xl font-bold tracking-tight">Institute Dashboard</h2>
<p class="text-sm text-slate-500 dark:text-slate-400">Overview of your coaching center's activity today.</p>
</div>
<div class="grid grid-cols-2 gap-4 px-4">
<div class="flex flex-col gap-3 rounded-2xl p-5 border border-slate-100 dark:border-slate-800 bg-white dark:bg-slate-900 shadow-sm">
<div class="flex items-center justify-between">
<div class="h-10 w-10 rounded-xl bg-primary/10 flex items-center justify-center">
<span class="material-symbols-outlined text-primary">person</span>
</div>
</div>
<div>
<p class="text-slate-500 dark:text-slate-400 text-[10px] font-bold uppercase tracking-widest">Total Students</p>
<p class="text-2xl font-bold mt-0.5">{{ number_format($studentCount) }}</p>
</div>
</div>
<div class="flex flex-col gap-3 rounded-2xl p-5 border border-slate-100 dark:border-slate-800 bg-white dark:bg-slate-900 shadow-sm">
<div class="flex items-center justify-between">
<div class="h-10 w-10 rounded-xl bg-primary/10 flex items-center justify-center">
<span class="material-symbols-outlined text-primary">record_voice_over</span>
</div>
</div>
<div>
<p class="text-slate-500 dark:text-slate-400 text-[10px] font-bold uppercase tracking-widest">Total Teachers</p>
<p class="text-2xl font-bold mt-0.5">{{ $teacherCount }}</p>
</div>
</div>
<div class="flex flex-col gap-3 rounded-2xl p-5 border border-slate-100 dark:border-slate-800 bg-white dark:bg-slate-900 shadow-sm">
<div class="flex items-center justify-between">
<div class="h-10 w-10 rounded-xl bg-primary/10 flex items-center justify-center">
<span class="material-symbols-outlined text-primary">layers</span>
</div>
</div>
<div>
<p class="text-slate-500 dark:text-slate-400 text-[10px] font-bold uppercase tracking-widest">Total Batches</p>
<p class="text-2xl font-bold mt-0.5">{{ $batchCount }}</p>
</div>
</div>
<div class="flex flex-col gap-3 rounded-2xl p-5 border border-slate-100 dark:border-slate-800 bg-white dark:bg-slate-900 shadow-sm relative overflow-hidden">
<div class="flex items-center justify-between">
<div class="h-10 w-10 rounded-xl bg-primary/10 flex items-center justify-center">
<span class="material-symbols-outlined text-primary">task_alt</span>
</div>
<span class="text-[10px] font-bold text-green-600 bg-green-100 px-1.5 py-0.5 rounded-full">+2%</span>
</div>
<div>
<p class="text-slate-500 dark:text-slate-400 text-[10px] font-bold uppercase tracking-widest">Today Attendance</p>
<p class="text-2xl font-bold mt-0.5">{{ $todayAttendance }}%</p>
</div>
</div>
</div>
<section class="mt-8">
<div class="flex items-center gap-2 px-4 mb-4">
<span class="material-symbols-outlined text-primary">bolt</span>
<h3 class="text-lg font-bold">Quick Actions</h3>
</div>
<div class="grid grid-cols-2 gap-4 px-4">
<a href="{{ url('/students') }}" class="group flex flex-col items-center justify-center gap-4 rounded-2xl bg-white dark:bg-slate-900 border border-slate-100 dark:border-slate-800 p-6 shadow-sm active:scale-95 transition-all w-full">
<div class="h-14 w-14 rounded-full bg-primary/10 flex items-center justify-center text-primary group-hover:bg-primary group-hover:text-white transition-all">
<span class="material-symbols-outlined text-2xl">person_add</span>
</div>
<span class="text-sm font-bold text-slate-700 dark:text-slate-200">Add Student</span>
</a>
<a href="{{ url('/batches') }}" class="group flex flex-col items-center justify-center gap-4 rounded-2xl bg-white dark:bg-slate-900 border border-slate-100 dark:border-slate-800 p-6 shadow-sm active:scale-95 transition-all w-full">
<div class="h-14 w-14 rounded-full bg-primary/10 flex items-center justify-center text-primary group-hover:bg-primary group-hover:text-white transition-all">
<span class="material-symbols-outlined text-2xl">library_add</span>
</div>
<span class="text-sm font-bold text-slate-700 dark:text-slate-200">Add Batch</span>
</a>
<a href="{{ url('/fees') }}" class="group flex flex-col items-center justify-center gap-4 rounded-2xl bg-white dark:bg-slate-900 border border-slate-100 dark:border-slate-800 p-6 shadow-sm active:scale-95 transition-all w-full">
<div class="h-14 w-14 rounded-full bg-primary/10 flex items-center justify-center text-primary group-hover:bg-primary group-hover:text-white transition-all">
<span class="material-symbols-outlined text-2xl">account_balance_wallet</span>
</div>
<span class="text-sm font-bold text-slate-700 dark:text-slate-200">Fee Entry</span>
</a>
<a href="{{ url('/attendance') }}" class="group flex flex-col items-center justify-center gap-4 rounded-2xl bg-white dark:bg-slate-900 border border-slate-100 dark:border-slate-800 p-6 shadow-sm active:scale-95 transition-all w-full">
<div class="h-14 w-14 rounded-full bg-primary/10 flex items-center justify-center text-primary group-hover:bg-primary group-hover:text-white transition-all">
<span class="material-symbols-outlined text-2xl">fact_check</span>
</div>
<span class="text-sm font-bold text-slate-700 dark:text-slate-200">Attendance</span>
</a>
</div>
</section>
<section class="mt-8 px-4 pb-12">
<div class="rounded-2xl bg-primary/5 border border-primary/10 p-5">
<div class="flex items-center justify-between mb-4">
<h4 class="font-bold text-primary flex items-center gap-2">
<span class="material-symbols-outlined text-xl">event</span>
                            Upcoming Classes
                        </h4>
<a class="text-xs font-bold text-primary hover:underline" href="#">View Schedule</a>
</div>
<div class="space-y-3">
@forelse($upcomingBatches as $batch)
<div class="flex items-center gap-3 bg-white dark:bg-slate-800 p-4 rounded-xl shadow-sm border border-slate-50 dark:border-slate-700">
<div class="h-12 w-12 flex flex-col items-center justify-center bg-primary/10 rounded-lg text-primary text-xl">
<span class="material-symbols-outlined">class</span>
</div>
<div class="flex-1">
<p class="text-sm font-bold">{{ $batch->name }}</p>
<p class="text-[10px] text-slate-500 font-medium">{{ $batch->teacher_name }} • {{ $batch->schedule_time }}</p>
</div>
</div>
@empty
<div class="p-4 text-center text-sm text-slate-500">No batches available.</div>
@endforelse
</div>
</div>
</section>
</main>
<nav class="fixed bottom-0 left-0 right-0 z-50 flex border-t border-slate-100 dark:border-slate-800 bg-white/95 dark:bg-slate-900/95 backdrop-blur-md px-2 pb-8 pt-3">
<a class="flex flex-1 flex-col items-center justify-center gap-1 text-primary nav-active" href="{{ url('/') }}">
<span class="material-symbols-outlined">home</span>
<p class="text-[10px] font-bold leading-normal tracking-tight">Home</p>
</a>
<a class="flex flex-1 flex-col items-center justify-center gap-1 text-slate-400 dark:text-slate-500" href="{{ url('/students') }}">
<span class="material-symbols-outlined">group</span>
<p class="text-[10px] font-bold leading-normal tracking-tight">Students</p>
</a>
<a class="flex flex-1 flex-col items-center justify-center gap-1 text-slate-400 dark:text-slate-500" href="{{ url('/batches') }}">
<span class="material-symbols-outlined">layers</span>
<p class="text-[10px] font-bold leading-normal tracking-tight">Batches</p>
</a>
<a class="flex flex-1 flex-col items-center justify-center gap-1 text-slate-400 dark:text-slate-500" href="{{ url('/fees') }}">
<span class="material-symbols-outlined">account_balance_wallet</span>
<p class="text-[10px] font-bold leading-normal tracking-tight">Fees</p>
</a>
<a class="flex flex-1 flex-col items-center justify-center gap-1 text-slate-400 dark:text-slate-500" href="{{ url('/attendance') }}">
<span class="material-symbols-outlined">settings</span>
<p class="text-[10px] font-bold leading-normal tracking-tight">Settings</p>
</a>
</nav>
</div>

</body></html>