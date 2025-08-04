<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ config('app.name', 'Laravel') }} | To-Do List</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gradient-to-tr from-gray-100 to-blue-100 dark:from-gray-900 dark:to-gray-800 text-gray-900 dark:text-white min-h-screen flex flex-col font-sans">

    <!-- Navbar -->
    <nav class="bg-white dark:bg-gray-900 shadow-md fixed w-full z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16 items-center">
                <div class="flex items-center space-x-4">
                    <a href="{{ route('dashboard') }}" class="text-xl font-bold text-blue-600 dark:text-blue-400 hover:text-blue-800 transition">
                        📝 To-Do App
                    </a>
                    <a href="{{ route('tasks.index') }}" class="text-sm text-gray-700 dark:text-gray-300 hover:text-blue-600 transition">Tugas</a>
                </div>

                <div class="flex items-center space-x-4">
                    @auth
                        <span class="hidden sm:inline text-sm text-gray-600 dark:text-gray-300">
                            👋 {{ Auth::user()->name }}
                        </span>
                        <a href="{{ route('profile.edit') }}" class="text-sm text-gray-600 dark:text-gray-300 hover:text-blue-500">Profil</a>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="text-sm text-red-500 hover:text-red-700">Keluar</button>
                        </form>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    <!-- Spacer -->
    <div class="h-16"></div>

    <!-- Main Content -->
    <main class="flex-grow container mx-auto px-4 py-8">
        <div class="bg-white dark:bg-gray-800 shadow-md rounded-xl p-6 sm:p-8">
            @yield('content')

            @isset($tasks)
                <!-- Deadline Tugas -->
                <div class="mt-10">
                    <h2 class="text-xl font-semibold text-red-600 dark:text-red-400 mb-4">Deadline < 3 Hari</h2>
                    <ul>
                        @foreach ($tasks->whereBetween('deadline', [now(), now()->addDays(3)])->where('status', '!=', 'selesai') as $task)
                            <li class="mb-2 p-3 border rounded-lg bg-red-100 dark:bg-red-900">
                                <strong>{{ $task->title }}</strong><br>
                                Deadline: {{ \Carbon\Carbon::parse($task->deadline)->format('d M Y') }}<br>
                                Status: <span class="font-semibold">{{ ucfirst($task->status) }}</span>
                            </li>
                        @endforeach
                    </ul>
                </div>

                <!-- Kategori Berdasarkan Status -->
                <div class="mt-10">
                    <h2 class="text-xl font-semibold text-blue-700 dark:text-blue-400 mb-4">Kategori Berdasarkan Status</h2>

                    @php
                        $categories = [
                            'penting sekali' => 'bg-red-200 dark:bg-red-900',
                            'menengah' => 'bg-yellow-200 dark:bg-yellow-900',
                            'tidak harus' => 'bg-green-200 dark:bg-green-900'
                        ];
                    @endphp

                    @foreach ($categories as $status => $bg)
                        @php
                            $filtered = $tasks->where('status', $status);
                        @endphp
                        @if ($filtered->count())
                            <div class="mb-6">
                                <h3 class="text-lg font-semibold capitalize mb-2">{{ $status }}</h3>
                                <ul>
                                    @foreach ($filtered as $task)
                                        <li class="mb-2 p-3 border rounded-lg {{ $bg }}">
                                            <strong>{{ $task->title }}</strong><br>
                                            Deadline: {{ \Carbon\Carbon::parse($task->deadline)->format('d M Y') }}
                                        </li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif
                    @endforeach
                </div>
            @endisset
        </div>
    </main>

    <!-- Footer -->
    <footer class="bg-white dark:bg-gray-900 border-t border-gray-200 dark:border-gray-700 mt-10">
        <div class="max-w-7xl mx-auto px-4 py-4 text-center text-sm text-gray-600 dark:text-gray-400">
            &copy; {{ date('Y') }} <strong>To-Do App</strong> · Dibuat oleh <span class="font-semibold">Iqbal</span>
        </div>
    </footer>

</body>
</html>
