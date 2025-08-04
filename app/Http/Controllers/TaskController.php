<?php

namespace App\Http\Controllers;

use App\Models\Task;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TaskController extends Controller
{
    /**
     * Menampilkan daftar tugas milik user (sendiri dan yang didelegasikan)
     */
    public function index()
{
    $user = Auth::user();

    // Ambil semua tugas milik user atau yang didelegasikan ke user, sekaligus eager-load relasi user dan assignedTo
    $tasks = Task::with(['user', 'assignedTo'])
        ->where('user_id', $user->id)
        ->orWhere('assigned_to', $user->id)
        ->orderBy('deadline', 'asc')
        ->get();

    // Hitung jumlah tugas dengan prioritas tinggi
    $importantCount = $tasks->where('priority', 'high')->count();

    // Tugas dengan deadline dalam 3 hari ke depan
    $upcomingTasks = $tasks->filter(function ($task) {
        return $task->deadline &&
               $task->deadline >= now()->toDateString() &&
               $task->deadline <= now()->addDays(3)->toDateString();
    });

    // Kelompokkan berdasarkan status
    $grouped = $tasks->groupBy('status');

    return view('tasks.index', [
        'upcomingTasks' => $upcomingTasks,
        'grouped' => $grouped,
        'importantCount' => $importantCount,
        'tasks' => $tasks
    ]);
}


    /**
     * Form tambah tugas
     */
    public function create()
    {
        $users = User::all();
        return view('tasks.create', compact('users'));
    }

    /**
     * Simpan data tugas baru
     */
    public function store(Request $request)
    {
        $request->validate([
            'title'       => 'required|string|max:255',
            'description' => 'nullable|string',
            'priority'    => 'required|in:low,medium,high',
            'deadline'    => 'nullable|date',
            'status'      => 'required|in:penting,menengah,tidak_penting',
            'assigned_to' => 'nullable|exists:users,id',
        ]);

        Task::create([
            'title'        => $request->title,
            'description'  => $request->description,
            'priority'     => $request->priority,
            'deadline'     => $request->deadline,
            'status'       => $request->status,
            'user_id'      => Auth::id(),
            'assigned_to'  => $request->assigned_to,
            'is_completed' => $request->has('is_completed'),
        ]);

        return redirect()->route('tasks.index')
            ->with('success', 'Tugas berhasil dibuat.');
    }

    /**
     * Form edit tugas
     */
    public function edit(Task $task)
    {
        $this->authorize('update', $task);

        $users = User::all();
        return view('tasks.edit', compact('task', 'users'));
    }

    /**
     * Update data tugas
     */
    public function update(Request $request, Task $task)
    {
        $this->authorize('update', $task);

        $request->validate([
            'title'       => 'required|string|max:255',
            'description' => 'nullable|string',
            'priority'    => 'required|in:low,medium,high',
            'deadline'    => 'nullable|date',
            'status'      => 'required|in:penting,menengah,tidak_penting',
            'assigned_to' => 'nullable|exists:users,id',
        ]);

        $task->update([
            'title'        => $request->title,
            'description'  => $request->description,
            'priority'     => $request->priority,
            'deadline'     => $request->deadline,
            'status'       => $request->status,
            'assigned_to'  => $request->assigned_to,
            'is_completed' => $request->has('is_completed'),
        ]);

        return redirect()->route('tasks.index')
            ->with('success', 'Tugas berhasil diupdate.');
    }

    /**
     * Hapus data tugas
     */
    public function destroy(Task $task)
    {
        $this->authorize('delete', $task);
        $task->delete();

        return redirect()->route('tasks.index')
            ->with('success', 'Tugas berhasil dihapus.');
    }
}
