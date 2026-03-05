<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Student - EXCELLENT EDUCATION POINT</title>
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
            <a href="{{ url('/students') }}" class="text-slate-500 cursor-pointer flex size-10 items-center justify-center rounded-full hover:bg-slate-50 dark:hover:bg-slate-800 transition-colors">
                <span class="material-symbols-outlined">arrow_back_ios</span>
            </a>
            <h1 class="text-xl font-bold tracking-tight">Edit Student</h1>
            <div class="size-10"></div>
        </header>

        <main class="p-6">
            <form action="{{ url('/students/'.$student->id) }}" method="POST" class="space-y-4">
                @csrf
                @method('PUT')
                
                <div>
                    <label class="block text-sm font-semibold mb-1 text-slate-700 dark:text-slate-300">Full Name</label>
                    <input type="text" name="name" value="{{ old('name', $student->name) }}" required class="w-full bg-slate-50 dark:bg-slate-800 border-none rounded-xl py-3 px-4 focus:ring-2 focus:ring-primary shadow-sm text-sm" />
                </div>
                
                <div>
                    <label class="block text-sm font-semibold mb-1 text-slate-700 dark:text-slate-300">Father's Name</label>
                    <input type="text" name="father_name" value="{{ old('father_name', $student->father_name) }}" required class="w-full bg-slate-50 dark:bg-slate-800 border-none rounded-xl py-3 px-4 focus:ring-2 focus:ring-primary shadow-sm text-sm" />
                </div>

                <div>
                    <label class="block text-sm font-semibold mb-1 text-slate-700 dark:text-slate-300">Phone Mobile</label>
                    <input type="text" name="phone" value="{{ old('phone', $student->phone) }}" required class="w-full bg-slate-50 dark:bg-slate-800 border-none rounded-xl py-3 px-4 focus:ring-2 focus:ring-primary shadow-sm text-sm" />
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-semibold mb-1 text-slate-700 dark:text-slate-300">Class Level</label>
                        <input type="text" name="class_level" value="{{ old('class_level', $student->class_level) }}" required class="w-full bg-slate-50 dark:bg-slate-800 border-none rounded-xl py-3 px-4 focus:ring-2 focus:ring-primary shadow-sm text-sm" />
                    </div>
                    <div>
                        <label class="block text-sm font-semibold mb-1 text-slate-700 dark:text-slate-300">Fee Status</label>
                        <select name="fee_status" class="w-full bg-slate-50 dark:bg-slate-800 border-none rounded-xl py-3 px-4 focus:ring-2 focus:ring-primary shadow-sm text-sm">
                            <option value="Paid" {{ $student->fee_status == 'Paid' ? 'selected' : '' }}>Paid</option>
                            <option value="Pending" {{ $student->fee_status == 'Pending' ? 'selected' : '' }}>Pending</option>
                        </select>
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-semibold mb-1 text-slate-700 dark:text-slate-300">Assign Batch</label>
                    <select name="batch_id" required class="w-full bg-slate-50 dark:bg-slate-800 border-none rounded-xl py-3 px-4 focus:ring-2 focus:ring-primary shadow-sm text-sm">
                        @foreach($batches as $batch)
                            <option value="{{ $batch->id }}" {{ $student->batch_id == $batch->id ? 'selected' : '' }}>{{ $batch->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="pt-6">
                    <button type="submit" class="w-full bg-primary text-white font-bold py-4 rounded-xl shadow-lg shadow-primary/30 active:scale-[0.98] transition-all">Update Student</button>
                </div>
            </form>
        </main>
    </div>
</body>
</html>
