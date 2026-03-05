<!DOCTYPE html>
<html lang="en"><head>
<meta charset="utf-8"/>
<meta content="width=device-width, initial-scale=1.0" name="viewport"/>
<title>Fees - EXCELLENT EDUCATION POINT</title>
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
        body { font-family: 'Lexend', sans-serif; }
        .hide-scrollbar::-webkit-scrollbar { display: none; }
        .hide-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }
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
<div class="relative flex h-screen w-full flex-col overflow-hidden bg-background-light dark:bg-background-dark">
<header class="flex items-center justify-between px-4 pt-6 pb-2 bg-background-light dark:bg-background-dark">
<a href="{{ url('/') }}" class="flex items-center gap-3">
<span class="material-symbols-outlined text-slate-900 dark:text-slate-100 cursor-pointer">arrow_back_ios</span>
<h1 class="text-xl font-bold tracking-tight">Fee Management</h1>
</a>
</header>
<div id="directory-container" class="flex-1 overflow-y-auto pb-32">
<form method="GET" action="{{ url('/fees') }}" class="px-4 pt-6 pb-2">
<div class="relative">
<span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-slate-400">search</span>
<input name="search" value="{{ request('search') }}" class="w-full rounded-xl border-none bg-white dark:bg-slate-900 py-3 pl-10 pr-4 text-sm focus:ring-2 focus:ring-primary shadow-sm" placeholder="Search student name..." type="text"/>
</div>
</form>
<div class="flex overflow-x-auto gap-4 p-4 hide-scrollbar">
<div class="flex min-w-[160px] flex-1 flex-col gap-2 rounded-xl p-4 bg-white dark:bg-slate-900 border border-slate-100 dark:border-slate-800 shadow-sm">
<div class="flex items-center gap-2 text-primary">
<span class="material-symbols-outlined text-xl">account_balance_wallet</span>
<p class="text-xs font-medium uppercase tracking-wider opacity-70">Collected</p>
</div>
<p class="text-2xl font-bold leading-tight text-primary">${{ number_format($totalCollected) }}</p>
</div>
<div class="flex min-w-[160px] flex-1 flex-col gap-2 rounded-xl p-4 bg-white dark:bg-slate-900 border border-slate-100 dark:border-slate-800 shadow-sm">
<div class="flex items-center gap-2 text-amber-500">
<span class="material-symbols-outlined text-xl">pending_actions</span>
<p class="text-xs font-medium uppercase tracking-wider opacity-70">Pending</p>
</div>
<p class="text-2xl font-bold leading-tight text-primary">${{ number_format($totalPending) }}</p>
<p class="text-rose-500 text-xs font-semibold flex items-center">
<span class="material-symbols-outlined text-sm mr-1">priority_high</span>{{ $pendingStudentsCount }} student(s) with dues
            </p>
</div>
</div>
<div class="px-4 py-2">
<a href="{{ url('/fees/create') }}" class="w-full flex items-center justify-center gap-2 bg-primary text-white py-4 rounded-xl font-bold shadow-lg shadow-primary/20 active:scale-95 transition-transform">
<span class="material-symbols-outlined">add_circle</span>
            Add Fee Entry
        </a>
</div>
<div class="flex border-b border-slate-200 dark:border-slate-800 mx-4 mt-6">
<button class="flex-1 pb-3 text-sm font-bold border-b-2 border-primary text-primary">Recent Activity</button>
<button class="flex-1 pb-3 text-sm font-medium text-slate-500">All Students</button>
<button class="flex-1 pb-3 text-sm font-medium text-slate-500">Analytics</button>
</div>
<div class="px-4 py-4 space-y-4">
<div class="flex items-center justify-between">
<h3 class="font-bold text-lg">Transactions</h3>
<button class="text-primary text-sm font-semibold">View All</button>
</div>
@foreach($fees as $fee)
<div class="flex items-center gap-4 {{ $fee->status == 'Overdue' ? 'bg-rose-50 dark:bg-rose-900/10 border-rose-100 dark:border-rose-900/30' : 'bg-white dark:bg-slate-900 border-slate-100 dark:border-slate-800' }} p-4 rounded-xl border shadow-sm">
<div class="size-12 rounded-full overflow-hidden bg-slate-200 flex-shrink-0">
<img class="w-full h-full object-cover" src="https://ui-avatars.com/api/?name={{ urlencode($fee->student->name ?? 'Student') }}&background=random"/>
</div>
<div class="flex-1">
<div class="flex justify-between items-start">
<p class="font-bold text-slate-900 dark:text-slate-100">{{ $fee->student->name ?? 'Unknown' }}</p>
<p class="{{ $fee->status == 'Overdue' ? 'text-rose-500' : 'text-emerald-500' }} font-bold">{{ $fee->status == 'Paid' ? '+' : '' }}${{ number_format($fee->amount_paid) }}</p>
</div>
<p class="text-xs text-slate-500 dark:text-slate-400 mt-0.5">{{ $fee->transaction_type }} • {{ \Carbon\Carbon::parse($fee->transaction_date)->diffForHumans() }}</p>
<div class="mt-2 w-full {{ $fee->status == 'Overdue' ? 'bg-rose-200 dark:bg-rose-900/30' : 'bg-slate-100 dark:bg-slate-800' }} h-1.5 rounded-full overflow-hidden">
<div class="{{ $fee->status == 'Overdue' ? 'bg-rose-500' : 'bg-primary' }} h-full rounded-full" style="width: {{ $fee->total_amount > 0 ? min(100, round(($fee->amount_paid / $fee->total_amount) * 100)) : 0 }}%"></div>
</div>
<p class="text-[10px] {{ $fee->status == 'Overdue' ? 'text-rose-500' : 'text-slate-400' }} mt-1 uppercase font-semibold">
@if($fee->amount_paid >= $fee->total_amount) Fully Paid • ${{ number_format($fee->total_amount) }} @else {{ $fee->status }} ${{ number_format($fee->amount_paid) }} / ${{ number_format($fee->total_amount) }} @endif
</p>
<div class="flex justify-between items-center mt-3 border-t {{ $fee->status == 'Overdue' ? 'border-rose-100 dark:border-rose-900/30' : 'border-slate-100 dark:border-slate-800' }} pt-3">
    <a href="{{ url('/fees/'.$fee->id.'/edit') }}" class="text-primary text-[10px] font-bold uppercase tracking-wider flex items-center gap-1">
        <span class="material-symbols-outlined text-[14px]">edit</span> Edit
    </a>
    <form action="{{ url('/fees/'.$fee->id) }}" method="POST" class="inline" onsubmit="return confirm('Delete this fee?');">
        @csrf
        @method('DELETE')
        <button type="submit" class="text-rose-500 text-[10px] font-bold uppercase tracking-wider flex items-center gap-1">
            <span class="material-symbols-outlined text-[14px]">delete</span> Delete
        </button>
    </form>
</div>
</div>
</div>
@endforeach
</div>
</div>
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
<a class="flex flex-col items-center gap-1.5 text-slate-400" href="{{ url('/batches') }}">
<span class="material-symbols-outlined text-[24px]">layers</span>
<span class="text-[11px] font-semibold">Batches</span>
</a>
<a class="flex flex-col items-center gap-1.5 text-primary" href="{{ url('/fees') }}">
<span class="material-symbols-outlined text-[24px] font-bold" style="font-variation-settings: 'FILL' 1, 'wght' 600;">account_balance_wallet</span>
<span class="text-[11px] font-bold">Fees</span>
</a>
<a class="flex flex-col items-center gap-1.5 text-slate-400" href="{{ url('/attendance') }}">
<span class="material-symbols-outlined text-[24px]">fact_check</span>
<span class="text-[11px] font-semibold">Attendance</span>
</a>
</nav>
</div>
<div class="fixed top-0 right-0 -z-10 h-64 w-64 bg-primary/5 blur-[100px] rounded-full translate-x-1/2 -translate-y-1/2"></div>
<div class="fixed bottom-0 left-0 -z-10 h-64 w-64 bg-primary/5 blur-[100px] rounded-full -translate-x-1/2 translate-y-1/2"></div>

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