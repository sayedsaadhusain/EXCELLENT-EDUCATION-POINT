<!DOCTYPE html>
<html class="light" lang="en"><head>
<meta charset="utf-8"/>
<meta content="width=device-width, initial-scale=1.0" name="viewport"/>
<title>Batches - EXCELLENT EDUCATION POINT</title>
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
        body {
            min-height: max(884px, 100dvh);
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
<body class="bg-background-light dark:bg-background-dark font-display text-slate-900 dark:text-slate-100 antialiased">
<div class="relative flex h-screen w-full flex-col overflow-hidden">
<header class="flex items-center justify-between px-4 pt-6 pb-2 bg-background-light dark:bg-background-dark">
<a href="{{ url('/') }}" class="flex items-center gap-3">
<span class="material-symbols-outlined text-slate-900 dark:text-slate-100 cursor-pointer">arrow_back_ios</span>
<h1 class="text-xl font-bold tracking-tight">Batches</h1>
</a>
<a href="{{ url('/batches/create') }}" class="bg-primary text-white p-2.5 rounded-full flex items-center justify-center shadow-lg shadow-primary/30">
<span class="material-symbols-outlined">add</span>
</a>
</header>
<div id="directory-container" class="flex-1 overflow-y-auto pb-32">
<form method="GET" action="{{ url('/batches') }}" class="px-4 py-2">
<div class="relative">
<span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-sm">search</span>
<input name="search" value="{{ request('search') }}" class="w-full bg-white dark:bg-slate-800 border-none rounded-xl py-3 pl-10 pr-4 text-sm focus:ring-2 focus:ring-primary shadow-sm text-slate-600 dark:text-slate-300" placeholder="Search batches or subjects..." type="text"/>
</div>
</form>
<div class="flex gap-4 px-4 py-4 overflow-x-auto no-scrollbar">
<div class="flex flex-col min-w-[120px] bg-white dark:bg-slate-800 p-3 rounded-xl shadow-sm border border-slate-100 dark:border-slate-800">
<span class="text-xs text-slate-500 font-medium">Active Batches</span>
<span class="text-xl font-bold text-primary">{{ $activeBatchesCount }}</span>
</div>
<div class="flex flex-col min-w-[120px] bg-white dark:bg-slate-800 p-3 rounded-xl shadow-sm border border-slate-100 dark:border-slate-800">
<span class="text-xs text-slate-500 font-medium">Total Students</span>
<span class="text-xl font-bold text-primary">{{ $totalStudentsCount }}</span>
</div>
<div class="flex flex-col min-w-[120px] bg-white dark:bg-slate-800 p-3 rounded-xl shadow-sm border border-slate-100 dark:border-slate-800">
<span class="text-xs text-slate-500 font-medium">Pending Fees</span>
<span class="text-xl font-bold text-amber-500">{{ $pendingFeesCount }}</span>
</div>
</div>
<h3 class="text-slate-900 dark:text-slate-100 text-lg font-bold px-4 pb-3 pt-2">Current Schedule</h3>
@foreach($batches as $batch)
<div class="px-4 mb-4 @container">
<div class="flex flex-col bg-white dark:bg-slate-800 rounded-xl overflow-hidden shadow-sm border border-slate-100 dark:border-slate-800">
<div class="relative w-full aspect-[21/9] bg-slate-200 dark:bg-slate-700">
<div class="absolute inset-0 bg-cover bg-center" style='background-image: url("https://lh3.googleusercontent.com/aida-public/AB6AXuD28Sdez82Pu28FEk88n-BKTdY0_DwIZpsv5GJDWCv8SVHXOvsQ85SpGn6tqS9qPVAcQZRH_IupoEhha2iqXx6KvNXhrs_ru7N-5Y30P-R0_rkDO03ZbSws2EQnTbCR_agubIwggE1aSjQLQdT1Koz1FmHMR2dV3kKo1JdanR1ryyVBJPHzsoQWVWcEuueETQ-RoVgh4DUs0ZD4a4PV2nDrtoP4NPPJVBJtBJ6xIFhNUwXLa3AXBtvTVEI-uVdD-7_y2QQSSdS4SotJ");'></div>
<div class="absolute top-3 right-3 bg-primary px-2 py-1 rounded-lg text-[10px] font-bold text-white uppercase tracking-wider shadow-sm">{{ $batch->type ?? 'Batch' }}</div>
</div>
<div class="flex flex-col p-4">
<div class="flex justify-between items-start mb-2">
<h3 class="text-slate-900 dark:text-slate-100 text-lg font-bold leading-tight">{{ $batch->name }}</h3>
<span class="flex items-center gap-1 text-primary dark:text-primary/90 text-xs font-bold bg-primary/10 dark:bg-primary/20 px-2 py-1 rounded-full">
<span class="material-symbols-outlined text-sm">group</span> {{ $batch->students->count() ?? 0 }}
                            </span>
</div>
<div class="space-y-2 mb-4">
<div class="flex items-center gap-2 text-slate-600 dark:text-slate-400">
<span class="material-symbols-outlined text-base">schedule</span>
<span class="text-sm">{{ $batch->schedule_time }} ({{ $batch->schedule_days }})</span>
</div>
<div class="flex items-center gap-2 text-slate-600 dark:text-slate-400">
<span class="material-symbols-outlined text-base">person</span>
<span class="text-sm">{{ $batch->teacher_name }} • {{ $batch->subject }}</span>
</div>
</div>
<div class="flex gap-2">
<a href="{{ url('/batches/'.$batch->id.'/edit') }}" class="flex-1 bg-primary text-white text-sm font-semibold py-2.5 rounded-lg active:scale-95 transition-all shadow-md shadow-primary/20 text-center flex items-center justify-center">
    Edit Batch
</a>
<form action="{{ url('/batches/'.$batch->id) }}" method="POST" class="inline" onsubmit="return confirm('Are you sure you want to delete this batch?');">
    @csrf
    @method('DELETE')
    <button type="submit" class="flex items-center justify-center size-10 bg-red-100 dark:bg-red-900/30 text-red-600 dark:text-red-400 rounded-lg active:scale-95 transition-all">
        <span class="material-symbols-outlined text-sm">delete</span>
    </button>
</form>
</div>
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
<a class="flex flex-col items-center gap-1.5 text-slate-400" href="{{ url('/students') }}">
<span class="material-symbols-outlined text-[24px]">group</span>
<span class="text-[11px] font-semibold">Students</span>
</a>
<a class="flex flex-col items-center gap-1.5 text-primary" href="{{ url('/batches') }}">
<span class="material-symbols-outlined text-[24px] font-bold" style="font-variation-settings: 'FILL' 1, 'wght' 600;">layers</span>
<span class="text-[11px] font-bold">Batches</span>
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
    if (searchInput) {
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
    }
});
</script>
</body></html>