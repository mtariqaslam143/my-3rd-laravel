<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Management Portal</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 p-10">

    <div class="max-w-6xl mx-auto">
        <h1 class="text-4xl font-extrabold text-center mb-10 text-blue-900">Student Management Portal</h1>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            @forelse($courses as $course)
                <div class="bg-white rounded-xl shadow-md overflow-hidden border-l-8 border-blue-600 p-6 hover:shadow-2xl transition-shadow">
                    <h2 class="text-2xl font-bold text-gray-800 mb-4">{{ $course->name }}</h2>
                    <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider mb-2">Registered Students</p>
                    
                    <ul class="space-y-2">
                        @forelse($course->students as $student)
                            <li class="bg-blue-50 text-blue-800 px-4 py-2 rounded-lg text-sm font-medium flex items-center">
                                <span class="mr-2">👤</span> {{ $student->name }}
                            </li>
                        @empty
                            <li class="text-gray-400 text-sm italic py-2">No students enrolled yet.</li>
                        @endforelse
                    </ul>
                </div>
            @empty
                <div class="col-span-3 text-center p-20 bg-white rounded-2xl shadow">
                    <p class="text-gray-500 text-xl font-medium">Database is empty. Please add some courses and students!</p>
                </div>
            @endforelse
        </div>
    </div>

</body>
</html>