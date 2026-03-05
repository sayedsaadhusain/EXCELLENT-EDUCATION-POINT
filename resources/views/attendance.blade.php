<!DOCTYPE html>
<html class="light" lang="en"><head>
<meta charset="utf-8"/>
<meta content="width=device-width, initial-scale=1.0" name="viewport"/>
<title>Attendance - EXCELLENT EDUCATION POINT</title>
<script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
<link href="https://fonts.googleapis.com/css2?family=Lexend:wght@300;400;500;600;700&amp;display=swap" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"/>
<script id="tailwind-config">
        tailwind.config = {
            darkMode: "class",
            theme: {
                extend: {
                    colors: {
                        "primary": "#137fec",
                        "background-light": "#f6f7f8",
                        "background-dark": "#101922",
                    },
                    fontFamily: {
                        "display": ["Lexend"]
                    },
                    borderRadius: {"DEFAULT": "0.5rem", "lg": "1rem", "xl": "1.5rem", "full": "9999px"},
                },
            },
        }
    </script>
<style>
        .material-symbols-outlined {
            font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
        }
        body {
            font-family: 'Lexend', sans-serif;
        }
        .ios-toggle:checked + .ios-toggle-label {
            background-color: #137fec;
        }
        .ios-toggle:checked + .ios-toggle-label::after {
            transform: translateX(1.25rem);
        }
    </style>
<style>
        body {
            min-height: max(884px, 100dvh);
        }
    </style>
<style>
    body {
      min-height: max(884px, 100dvh);
    }
  </style>
  </head>
<body class="bg-background-light dark:bg-background-dark text-slate-900 dark:text-slate-100 antialiased">
<div class="relative flex h-screen w-full flex-col overflow-hidden">
<header class="flex items-center justify-between px-4 pt-6 pb-4 bg-background-light dark:bg-background-dark">
<a href="{{ url('/') }}" class="flex items-center gap-3">
<span class="material-symbols-outlined text-slate-900 dark:text-slate-100 cursor-pointer">arrow_back_ios</span>
<h1 class="text-xl font-bold tracking-tight">Mark Attendance</h1>
</a>
</header>
<main class="flex-1 overflow-y-auto pb-48">
<form action="{{ url('/attendance') }}" method="POST">
@csrf
<section class="p-4 space-y-4">
<div class="bg-white dark:bg-slate-900 p-4 rounded-xl border border-slate-200 dark:border-slate-800 shadow-sm">
<h3 class="text-slate-900 dark:text-slate-100 text-sm font-semibold uppercase tracking-wider mb-3">Session Setup</h3>
<div class="grid grid-cols-1 gap-4">
<label class="flex flex-col gap-1.5">
<span class="text-slate-600 dark:text-slate-400 text-xs font-medium px-1">Batch Name</span>
<div class="relative">
<select class="appearance-none w-full rounded-lg border border-slate-200 dark:border-slate-800 bg-slate-50 dark:bg-slate-800 p-3.5 pr-10 text-slate-900 dark:text-slate-100 focus:ring-2 focus:ring-primary/20 focus:border-primary outline-none transition-all">
<option>Advanced Mathematics - A1</option>
<option>Physics Foundations - B2</option>
<option>Chemistry Lab - C3</option>
</select>
<span class="material-symbols-outlined absolute right-3 top-1/2 -translate-y-1/2 pointer-events-none text-slate-400">expand_more</span>
</div>
</label>
<label class="flex flex-col gap-1.5">
<span class="text-slate-600 dark:text-slate-400 text-xs font-medium px-1">Session Date</span>
<div class="relative">
<input name="attendance_date" required class="w-full rounded-lg border border-slate-200 dark:border-slate-800 bg-slate-50 dark:bg-slate-800 p-3.5 text-slate-900 dark:text-slate-100 focus:ring-2 focus:ring-primary/20 focus:border-primary outline-none transition-all" type="date" value="{{ date('Y-m-d') }}"/>
<span class="material-symbols-outlined absolute right-3 top-1/2 -translate-y-1/2 pointer-events-none text-slate-400">calendar_today</span>
</div>
</label>
</div>
</div>
<div class="flex items-center justify-between px-1">
<h2 class="text-slate-900 dark:text-slate-100 text-lg font-bold">Students <span class="text-sm font-normal text-slate-500 ml-1">(24 total)</span></h2>
<button class="text-primary text-sm font-medium">Mark All Present</button>
</div>
<div class="space-y-2">
@foreach($attendances as $attendance)
<div class="flex items-center gap-3 p-3 bg-white dark:bg-slate-900 rounded-xl border border-slate-100 dark:border-slate-800 shadow-sm {{ $attendance->status == 'Absent' ? 'opacity-75' : '' }}">
<div class="size-12 rounded-full bg-primary/10 flex items-center justify-center text-primary font-bold overflow-hidden {{ $attendance->status == 'Absent' ? 'grayscale' : '' }}">
<img class="w-full h-full object-cover" src="https://ui-avatars.com/api/?name={{ urlencode($attendance->student->name ?? 'Student') }}&background=random"/>
</div>
<div class="flex-1">
<p class="text-slate-900 dark:text-slate-100 font-semibold text-sm">{{ $attendance->student->name ?? 'Unknown' }}</p>
<p class="text-slate-500 text-[10px]">ID: #STU-{{ str_pad($attendance->student_id, 4, '0', STR_PAD_LEFT) }}</p>
</div>
<div class="flex items-center gap-4">
<div class="flex flex-col items-center">
<span class="text-[9px] text-slate-400 uppercase font-bold mb-1 tracking-wider">{{ $attendance->status }}</span>
<input name="attendance[{{ $attendance->student_id }}]" {{ $attendance->status == 'Present' ? 'checked' : '' }} class="hidden ios-toggle" id="stu-{{ $attendance->id }}" type="checkbox"/>
<label class="ios-toggle-label w-11 h-6 bg-slate-200 dark:bg-slate-700 rounded-full relative cursor-pointer transition-colors after:content-[''] after:absolute after:top-0.5 after:left-0.5 after:bg-white after:w-5 after:h-5 after:rounded-full after:transition-transform after:shadow-md" for="stu-{{ $attendance->id }}"></label>
</div>
</div>
</div>
@endforeach
</div>
</section>
</main>
<div class="absolute bottom-[90px] left-0 right-0 z-20 px-4">
<button type="submit" class="w-full bg-primary text-white font-bold py-4 rounded-xl shadow-lg shadow-primary/30 hover:bg-primary/90 transition-all active:scale-[0.98]">
    Save Attendance
</button>
</div>
</form>
<nav class="absolute bottom-0 left-0 right-0 bg-white dark:bg-slate-900 border-t border-slate-100 dark:border-slate-800 pb-8 pt-3 px-6 flex justify-between items-center z-10 shadow-[0_-4px_20px_rgba(0,0,0,0.03)]">
<a class="flex flex-col items-center gap-1.5 text-slate-400" href="{{ url('/') }}">
<span class="material-symbols-outlined text-[24px]">home</span>
<span class="text-[11px] font-semibold">Home</span>
</a>
<a class="flex flex-col items-center gap-1.5 text-slate-400" href="{{ url('/students') }}">
<span class="material-symbols-outlined text-[24px]">group</span>
<span class="text-[11px] font-semibold">Students</span>
</a>
<a class="flex flex-col items-center gap-1.5 text-slate-400" href="{{ url('/batches') }}">
<span class="material-symbols-outlined text-[24px]">layers</span>
<span class="text-[11px] font-semibold">Batches</span>
</a>
<a class="flex flex-col items-center gap-1.5 text-slate-400" href="{{ url('/fees') }}">
<span class="material-symbols-outlined text-[24px]">account_balance_wallet</span>
<span class="text-[11px] font-semibold">Fees</span>
</a>
<a class="flex flex-col items-center gap-1.5 text-primary" href="{{ url('/attendance') }}">
<span class="material-symbols-outlined text-[24px] font-bold" style="font-variation-settings: 'FILL' 1, 'wght' 600;">fact_check</span>
<span class="text-[11px] font-bold">Attendance</span>
</a>
</nav>
</div>

</body></html>