<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Daftar Tugas') }}
        </h2>
    </x-slot>

    <div class="py-6 max-w-7xl mx-auto sm:px-6 lg:px-8">

        {{-- Notifikasi Sukses --}}
        @if (session('success'))
            <div class="mb-4 px-4 py-2 bg-green-100 text-green-800 rounded">
                {{ session('success') }}
            </div>
        @endif

        {{-- Tugas Deadline ≤ 3 Hari --}}
        <h3 class="text-lg font-semibold mb-2">🕒 Tugas Deadline ≤ 3 Hari</h3>
        @if ($upcomingTasks->isEmpty())
            <p class="text-gray-500 italic">Tidak ada tugas mendekati deadline.</p>
        @else
            <div class="overflow-auto">
                <table class="w-full border text-sm bg-white shadow-md rounded">
                    <thead class="bg-gray-200 text-gray-700">
                        <tr>
                            <th class="p-2 border">Judul</th>
                            <th class="p-2 border">Deadline</th>
                            <th class="p-2 border">Status</th>
                            <th class="p-2 border">Diberikan Oleh</th>
                            <th class="p-2 border">Didelegasikan Ke</th>
                            <th class="p-2 border">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($upcomingTasks as $task)
                            <tr class="hover:bg-gray-50">
                                <td class="p-2 border">{{ $task->title }}</td>
                                <td class="p-2 border">{{ \Carbon\Carbon::parse($task->deadline)->format('d M Y') }}</td>
                                <td class="p-2 border">{{ ucfirst($task->status) }}</td>
                                <td class="p-2 border">{{ optional($task->user)->name ?? '-' }}</td>
                                <td class="p-2 border">{{ optional($task->assignedTo)->name ?? '-' }}</td>
                                <td class="p-2 border space-x-1">
                                    <a href="{{ route('tasks.edit', $task->id) }}" class="text-blue-600 hover:underline">Edit</a>
                                    |
                                    <form action="{{ route('tasks.destroy', $task->id) }}" method="POST" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-red-600 hover:underline" onclick="return confirm('Yakin hapus?')">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif

        {{-- Tugas Berdasarkan Status --}}
        <h3 class="text-lg font-semibold mt-6 mb-2">📂 Tugas Berdasarkan Status</h3>
        @foreach (['penting', 'menengah', 'tidak_penting'] as $kategori)
            <h4 class="mt-4 text-md font-semibold text-indigo-600 capitalize">{{ $kategori }}</h4>

            @php
                $filtered = $grouped[$kategori] ?? collect();
            @endphp

            @if ($filtered->isEmpty())
                <p class="text-gray-500 italic">Tidak ada tugas.</p>
            @else
                <div class="overflow-auto">
                    <table class="w-full border text-sm bg-white shadow-md rounded">
                        <thead class="bg-gray-100 text-gray-700">
                            <tr>
                                <th class="p-2 border">Judul</th>
                                <th class="p-2 border">Deadline</th>
                                <th class="p-2 border">Diberikan Oleh</th>
                                <th class="p-2 border">Didelegasikan Ke</th>
                                <th class="p-2 border">Status</th>
                                <th class="p-2 border">Selesai</th>
                                <th class="p-2 border">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($filtered as $task)
                                <tr class="hover:bg-gray-50">
                                    <td class="p-2 border">{{ $task->title }}</td>
                                    <td class="p-2 border">{{ \Carbon\Carbon::parse($task->deadline)->format('d M Y') }}</td>
                                    <td class="p-2 border">{{ optional($task->user)->name ?? '-' }}</td>
                                    <td class="p-2 border">{{ optional($task->assignedTo)->name ?? '-' }}</td>
                                    <td class="p-2 border">{{ ucfirst($task->status) }}</td>
                                    <td class="p-2 border">
                                        @if($task->is_completed)
                                            <span class="text-green-600 font-medium">✔ Selesai</span>
                                        @else
                                            <span class="text-gray-500">Belum</span>
                                        @endif
                                    </td>
                                    <td class="p-2 border space-x-1">
                                        <a href="{{ route('tasks.edit', $task->id) }}" class="text-blue-600 hover:underline">Edit</a>
                                        |
                                        <form action="{{ route('tasks.destroy', $task->id) }}" method="POST" class="inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-red-600 hover:underline" onclick="return confirm('Yakin hapus?')">Hapus</button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        @endforeach
    </div>
</x-app-layout>