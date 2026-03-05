<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Fee - EXCELLENT EDUCATION POINT</title>
    <script src="https://cdn.tailwindcss.com?plugins=forms"></script>
    <link href="https://fonts.googleapis.com/css2?family=Lexend:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet">
    <script>
        tailwind.config = { darkMode: "class", theme: { extend: { colors: { primary: "#137fec", "background-light": "#f6f7f8", "background-dark": "#101922" }, fontFamily: { display: ["Lexend"] } } } }
    </script>
</head>
<body class="bg-background-light dark:bg-background-dark font-display text-slate-900 dark:text-slate-100 min-h-screen">
    <div class="max-w-[430px] mx-auto bg-white dark:bg-slate-900 min-h-screen shadow-2xl relative">
        <header class="flex items-center px-4 py-6 justify-between border-b border-slate-100 dark:border-slate-800">
            <a href="{{ url('/fees') }}" class="text-slate-500 cursor-pointer flex size-10 items-center justify-center rounded-full hover:bg-slate-50 dark:hover:bg-slate-800 transition-colors">
                <span class="material-symbols-outlined">arrow_back_ios</span>
            </a>
            <h1 class="text-xl font-bold tracking-tight">Edit Fee Payment</h1>
            <div class="size-10"></div>
        </header>

        <main class="p-6">
            <form action="{{ url('/fees/'.$fee->id) }}" method="POST" class="space-y-4">
                @csrf
                @method('PUT')
                
                <div>
                    <label class="block text-sm font-semibold mb-1 text-slate-700 dark:text-slate-300">Select Student</label>
                    <select name="student_id" required class="w-full bg-slate-50 dark:bg-slate-800 border-none rounded-xl py-3 px-4 focus:ring-2 focus:ring-primary shadow-sm text-sm">
                        @foreach($students as $student)
                            <option value="{{ $student->id }}" {{ $fee->student_id == $student->id ? 'selected' : '' }}>{{ $student->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-semibold mb-1 text-slate-700 dark:text-slate-300">Amount Paid ($)</label>
                        <input type="number" step="0.01" name="amount_paid" value="{{ old('amount_paid', $fee->amount_paid) }}" required class="w-full bg-slate-50 dark:bg-slate-800 border-none rounded-xl py-3 px-4 focus:ring-2 focus:ring-primary shadow-sm text-sm font-bold text-emerald-500" />
                    </div>
                    <div>
                        <label class="block text-sm font-semibold mb-1 text-slate-700 dark:text-slate-300">Total Amount ($)</label>
                        <input type="number" step="0.01" name="total_amount" value="{{ old('total_amount', $fee->total_amount) }}" required class="w-full bg-slate-50 dark:bg-slate-800 border-none rounded-xl py-3 px-4 focus:ring-2 focus:ring-primary shadow-sm text-sm font-bold" />
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-semibold mb-1 text-slate-700 dark:text-slate-300">Transaction Date</label>
                    <div class="relative">
                        <input class="w-full rounded-xl border-none bg-slate-50 dark:bg-slate-800 py-3 pl-10 pr-4 text-sm focus:ring-2 focus:ring-primary shadow-sm block w-full" type="date" name="transaction_date" value="{{ old('transaction_date', $fee->transaction_date) }}" required />
                        <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none text-slate-400">calendar_today</span>
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-semibold mb-1 text-slate-700 dark:text-slate-300">Transaction Specifics (Type)</label>
                    <input type="text" name="transaction_type" value="{{ old('transaction_type', $fee->transaction_type) }}" required class="w-full bg-slate-50 dark:bg-slate-800 border-none rounded-xl py-3 px-4 focus:ring-2 focus:ring-primary shadow-sm text-sm" />
                </div>

                <div class="pt-6">
                    <button type="submit" class="w-full bg-primary text-white font-bold py-4 rounded-xl shadow-lg shadow-primary/30 active:scale-[0.98] transition-all">Update Payment</button>
                </div>
            </form>
        </main>
    </div>
</body>
</html>
