@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto p-4">
    <div class="bg-white rounded-xl shadow p-6 space-y-6">
        <div class="flex justify-between items-center border-b pb-4 mb-4">
            <div>
                <h1 class="text-3xl font-bold text-gray-800">📋 Dashboard To-Do List</h1>
                <p class="text-gray-600 mt-1">Selamat datang, {{ Auth::user()->name }}! Kelola tugasmu dengan mudah.</p>
            </div>
            <div class="flex gap-3">
                <a href="{{ route('tasks.index') }}" class="inline-flex items-center bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700 transition">
                    📄 Lihat Daftar Tugas
                </a>
                <a href="{{ route('tasks.create') }}" class="inline-flex items-center bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700 transition">
                    ➕ Tambah Tugas
                </a>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div class="bg-yellow-100 border-l-4 border-yellow-500 p-4 rounded shadow">
                <h2 class="text-lg font-semibold mb-2 flex items-center">🔥 Deadline Dekat</h2>
                <p class="text-2xl font-bold">{{ $deadlineCount }} tugas</p>
            </div>

            <div class="bg-red-100 border-l-4 border-red-500 p-4 rounded shadow">
                <h2 class="text-lg font-semibold mb-2 flex items-center">⚠️ Penting Sekali</h2>
                <p class="text-2xl font-bold">{{ $importantCount }} tugas</p>
            </div>

            <div class="bg-green-100 border-l-4 border-green-500 p-4 rounded shadow">
                <h2 class="text-lg font-semibold mb-2 flex items-center">✅ Total Tugas</h2>
                <p class="text-2xl font-bold">{{ $totalCount }} tugas</p>
            </div>
        </div>

        <footer class="text-center text-gray-400 mt-6 border-t pt-4">
            © 2025 <span class="font-semibold">To-Do App</span> · Dibuat oleh Iqbal
        </footer>
    </div>
</div>
@endsection
