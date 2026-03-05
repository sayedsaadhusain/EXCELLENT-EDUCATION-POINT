<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Batch - EXCELLENT EDUCATION POINT</title>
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
            <a href="{{ url('/batches') }}" class="text-slate-500 cursor-pointer flex size-10 items-center justify-center rounded-full hover:bg-slate-50 dark:hover:bg-slate-800 transition-colors">
                <span class="material-symbols-outlined">arrow_back_ios</span>
            </a>
            <h1 class="text-xl font-bold tracking-tight">Edit Batch</h1>
            <div class="size-10"></div>
        </header>

        <main class="p-6">
            <form action="{{ url('/batches/'.$batch->id) }}" method="POST" class="space-y-4">
                @csrf
                @method('PUT')
                
                <div>
                    <label class="block text-sm font-semibold mb-1 text-slate-700 dark:text-slate-300">Batch Name</label>
                    <input type="text" name="name" value="{{ old('name', $batch->name) }}" required class="w-full bg-slate-50 dark:bg-slate-800 border-none rounded-xl py-3 px-4 focus:ring-2 focus:ring-primary shadow-sm text-sm" />
                </div>
                
                <div>
                    <label class="block text-sm font-semibold mb-1 text-slate-700 dark:text-slate-300">Subject</label>
                    <input type="text" name="subject" value="{{ old('subject', $batch->subject) }}" required class="w-full bg-slate-50 dark:bg-slate-800 border-none rounded-xl py-3 px-4 focus:ring-2 focus:ring-primary shadow-sm text-sm" />
                </div>

                <div>
                    <label class="block text-sm font-semibold mb-1 text-slate-700 dark:text-slate-300">Class Level</label>
                    <input type="text" name="class_level" value="{{ old('class_level', $batch->class_level) }}" required class="w-full bg-slate-50 dark:bg-slate-800 border-none rounded-xl py-3 px-4 focus:ring-2 focus:ring-primary shadow-sm text-sm" />
                </div>

                <div>
                    <label class="block text-sm font-semibold mb-1 text-slate-700 dark:text-slate-300">Teacher Name</label>
                    <input type="text" name="teacher_name" value="{{ old('teacher_name', $batch->teacher_name) }}" required class="w-full bg-slate-50 dark:bg-slate-800 border-none rounded-xl py-3 px-4 focus:ring-2 focus:ring-primary shadow-sm text-sm" />
                </div>
                
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-semibold mb-1 text-slate-700 dark:text-slate-300">Schedule Time</label>
                        <input type="text" name="schedule_time" value="{{ old('schedule_time', $batch->schedule_time) }}" required class="w-full bg-slate-50 dark:bg-slate-800 border-none rounded-xl py-3 px-4 focus:ring-2 focus:ring-primary shadow-sm text-sm" />
                    </div>
                    <div>
                        <label class="block text-sm font-semibold mb-1 text-slate-700 dark:text-slate-300">Days</label>
                        <input type="text" name="schedule_days" value="{{ old('schedule_days', $batch->schedule_days) }}" required class="w-full bg-slate-50 dark:bg-slate-800 border-none rounded-xl py-3 px-4 focus:ring-2 focus:ring-primary shadow-sm text-sm" />
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-semibold mb-1 text-slate-700 dark:text-slate-300">Batch Type</label>
                    <select name="type" class="w-full bg-slate-50 dark:bg-slate-800 border-none rounded-xl py-3 px-4 focus:ring-2 focus:ring-primary shadow-sm text-sm">
                        <option value="Morning" {{ $batch->type == 'Morning' ? 'selected' : '' }}>Morning</option>
                        <option value="Evening" {{ $batch->type == 'Evening' ? 'selected' : '' }}>Evening</option>
                    </select>
                </div>

                <div class="pt-6">
                    <button type="submit" class="w-full bg-primary text-white font-bold py-4 rounded-xl shadow-lg shadow-primary/30 active:scale-[0.98] transition-all">Update Batch</button>
                </div>
            </form>
        </main>
    </div>
</body>
</html>
