<!DOCTYPE html>
<html lang="en"><head>
<meta charset="utf-8"/>
<meta content="width=device-width, initial-scale=1.0" name="viewport"/>
<title>Students - EXCELLENT EDUCATION POINT</title>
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
<style type="text/tailwindcss">
        :root {
            --primary-color: #137fec;
            --pending-bg: #fff7ed;
            --pending-text: #c2410c;
            --paid-bg: #f0fdf4;
            --paid-text: #15803d;
        }
        body {
            font-family: 'Lexend', sans-serif;
            min-height: max(884px, 100dvh);
        }
        .material-symbols-outlined {
            font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
        }
        .no-scrollbar::-webkit-scrollbar {
            display: none;
        }
        .no-scrollbar {
            -ms-overflow-style: none;
            scrollbar-width: none;
        }
    </style>
<style>
    body {
      min-height: max(884px, 100dvh);
    }
  </style>
  </head>
<body class="bg-background-light dark:bg-background-dark text-slate-900 dark:text-slate-100">
<div class="relative flex h-screen w-full flex-col overflow-hidden">
<header class="flex items-center justify-between px-4 pt-6 pb-2 bg-background-light dark:bg-background-dark">
<a href="{{ url('/') }}" class="flex items-center gap-3">
<span class="material-symbols-outlined text-slate-900 dark:text-slate-100 cursor-pointer">arrow_back_ios</span>
<h1 class="text-xl font-bold tracking-tight">Students</h1>
</a>
<a href="{{ url('/students/create') }}" class="bg-primary text-white p-2.5 rounded-full flex items-center justify-center shadow-lg shadow-primary/30">
<span class="material-symbols-outlined">person_add</span>
</a>
</header>
<form method="GET" action="{{ url('/students') }}" class="px-4 py-3 space-y-4">
<div class="relative group">
<div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
<span class="material-symbols-outlined text-slate-400">search</span>
</div>
<input name="search" value="{{ request('search') }}" class="block w-full pl-10 pr-3 py-3 bg-white dark:bg-slate-800 border-none rounded-2xl text-sm placeholder-slate-400 focus:ring-2 focus:ring-primary shadow-sm" placeholder="Search by name or mobile..." type="text"/>
<button type="submit" class="hidden"></button>
</div>
<div class="flex gap-2 overflow-x-auto pb-1 no-scrollbar">
<select name="batch_id" onchange="this.form.submit()" class="appearance-none pl-4 pr-10 py-2 bg-white dark:bg-slate-800 rounded-xl shadow-sm border border-slate-100 dark:border-slate-700 whitespace-nowrap text-sm font-medium focus:ring-primary w-auto">
    <option value="">All Batches</option>
    @foreach($batches as $batch)
        <option value="{{ $batch->id }}" {{ request('batch_id') == $batch->id ? 'selected' : '' }}>{{ $batch->name }}</option>
    @endforeach
</select>
<select name="class_level" onchange="this.form.submit()" class="appearance-none pl-4 pr-10 py-2 bg-white dark:bg-slate-800 rounded-xl shadow-sm border border-slate-100 dark:border-slate-700 whitespace-nowrap text-sm font-medium focus:ring-primary w-auto">
    <option value="">All Classes</option>
    @foreach($classLevels as $level)
        <option value="{{ $level }}" {{ request('class_level') == $level ? 'selected' : '' }}>{{ $level }}</option>
    @endforeach
</select>
<select name="fee_status" onchange="this.form.submit()" class="appearance-none pl-4 pr-10 py-2 bg-white dark:bg-slate-800 rounded-xl shadow-sm border border-slate-100 dark:border-slate-700 whitespace-nowrap text-sm font-medium focus:ring-primary w-auto">
    <option value="">Fee Status</option>
    <option value="Paid" {{ request('fee_status') == 'Paid' ? 'selected' : '' }}>Paid</option>
    <option value="Pending" {{ request('fee_status') == 'Pending' ? 'selected' : '' }}>Pending</option>
</select>
</div>
</form>
<div id="directory-container" class="flex-1 overflow-y-auto px-4 pb-32 space-y-3">
<div class="flex items-center justify-between py-2">
<h2 class="text-[10px] font-bold text-slate-500 uppercase tracking-[0.1em]">Directory ({{ $students->count() }} Students)</h2>
<span class="material-symbols-outlined text-slate-400 text-lg">sort</span>
</div>

@foreach($students as $student)
<div class="bg-white dark:bg-slate-800 rounded-2xl p-4 shadow-sm border border-slate-50 dark:border-slate-700/50">
<div class="flex justify-between items-start mb-4">
<div class="flex items-center gap-3">
<div class="w-12 h-12 rounded-full bg-primary/10 flex items-center justify-center text-primary font-bold text-base">
                        {{ substr($student->name, 0, 2) }}
                    </div>
<div>
<h3 class="font-bold text-slate-900 dark:text-slate-100">{{ $student->name }}</h3>
<p class="text-[11px] text-slate-500 dark:text-slate-400">Father: {{ $student->father_name }}</p>
</div>
</div>
<span class="px-2.5 py-1 rounded-lg {{ $student->fee_status == 'Paid' ? 'bg-[var(--paid-bg)] text-[var(--paid-text)]' : 'bg-[var(--pending-bg)] text-[var(--pending-text)]' }} text-[9px] font-bold uppercase tracking-wider">{{ $student->fee_status }}</span>
</div>
<div class="grid grid-cols-2 gap-y-3 text-[13px] border-t border-slate-50 dark:border-slate-700 pt-4">
<div class="flex items-center gap-2 text-slate-600 dark:text-slate-400">
<span class="material-symbols-outlined text-[16px]">phone</span>
<span>{{ $student->phone }}</span>
</div>
<div class="flex items-center gap-2 text-slate-600 dark:text-slate-400">
<span class="material-symbols-outlined text-[16px]">school</span>
<span>{{ $student->class_level }}</span>
</div>
<div class="flex items-center gap-2 text-slate-600 dark:text-slate-400">
<span class="material-symbols-outlined text-[16px]">schedule</span>
<span>Batch: {{ optional($student->batch)->name ?? 'None' }}</span>
</div>
<div class="flex justify-end gap-2 pr-1">
<a href="{{ url('/students/'.$student->id.'/edit') }}" class="text-primary text-[12px] font-semibold flex items-center bg-primary/10 px-2 py-1 rounded">
    <span class="material-symbols-outlined text-[14px] mr-1">edit</span> Edit
</a>
<form action="{{ url('/students/'.$student->id) }}" method="POST" class="inline" onsubmit="return confirm('Delete this student?');">
    @csrf
    @method('DELETE')
    <button type="submit" class="text-red-500 text-[12px] font-semibold flex items-center bg-red-50 dark:bg-red-900/20 px-2 py-1 rounded">
        <span class="material-symbols-outlined text-[14px] mr-1">delete</span> Delete
    </button>
</form>
</div>
</div>
</div>
@endforeach
</div>
<nav class="absolute bottom-0 left-0 right-0 bg-white dark:bg-slate-900 border-t border-slate-100 dark:border-slate-800 pb-8 pt-3 px-6 flex justify-between items-center z-10 shadow-[0_-4px_20px_rgba(0,0,0,0.03)]">
<a class="flex flex-col items-center gap-1.5 text-slate-400" href="{{ url('/') }}">
<span class="material-symbols-outlined text-[24px]">home</span>
<span class="text-[11px] font-semibold">Home</span>
</a>
<a class="flex flex-col items-center gap-1.5 text-primary" href="{{ url('/students') }}">
<span class="material-symbols-outlined text-[24px] font-bold" style="font-variation-settings: 'FILL' 1, 'wght' 600;">group</span>
<span class="text-[11px] font-bold">Students</span>
</a>
<a class="flex flex-col items-center gap-1.5 text-slate-400" href="{{ url('/batches') }}">
<span class="material-symbols-outlined text-[24px]">layers</span>
<span class="text-[11px] font-semibold">Batches</span>
</a>
<a class="flex flex-col items-center gap-1.5 text-slate-400" href="{{ url('/fees') }}">
<span class="material-symbols-outlined text-[24px]">account_balance_wallet</span>
<span class="text-[11px] font-semibold">Fees</span>
</a>
<a class="flex flex-col items-center gap-1.5 text-slate-400" href="{{ url('/attendance') }}">
<span class="material-symbols-outlined text-[24px]">fact_check</span>
<span class="text-[11px] font-semibold">Attendance</span>
</a>
</nav>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const searchInput = document.querySelector('input[name="search"]');
    const directoryContainer = document.getElementById('directory-container');
    
    let timeout = null;
    searchInput.addEventListener('input', function() {
        clearTimeout(timeout);
        timeout = setTimeout(() => {
            const form = this.closest('form');
            const url = new URL(form.action);
            const formData = new FormData(form);
            const params = new URLSearchParams(formData);
            url.search = params.toString();
            
            fetch(url, { headers: { 'X-Requested-With': 'XMLHttpRequest' } })
                .then(response => response.text())
                .then(html => {
                    const parser = new DOMParser();
                    const doc = parser.parseFromString(html, 'text/html');
                    const newContainer = doc.getElementById('directory-container');
                    if (newContainer && directoryContainer) {
                        directoryContainer.innerHTML = newContainer.innerHTML;
                        window.history.pushState({}, '', url);
                    }
                });
        }, 300); // 300ms debounce
    });
});
</script>
</body></html>