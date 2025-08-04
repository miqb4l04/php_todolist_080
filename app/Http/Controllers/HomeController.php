<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use App\Models\Task;

class HomeController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Show the application dashboard with task statistics.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index()
    {
        $user = auth()->user();

        $today = Carbon::today();
        $threeDaysFromNow = $today->copy()->addDays(3);

        // Hitung jumlah tugas dengan deadline dalam 3 hari ke depan
        $nearDeadlineCount = Task::where('user_id', $user->id)
            ->whereBetween('deadline', [$today, $threeDaysFromNow])
            ->count();

        // Hitung jumlah tugas dengan status "Penting Sekali"
        $importantCount = Task::where('user_id', $user->id) 
        ->where('priority', 'high')
        ->count();


        // Hitung total semua tugas user
        $totalTasks = Task::where('user_id', $user->id)->count();

        return view('dashboard', [
    'deadlineCount' => $nearDeadlineCount,
    'importantCount' => $importantCount,
    'totalCount' => $totalTasks,
]);

    }
}
