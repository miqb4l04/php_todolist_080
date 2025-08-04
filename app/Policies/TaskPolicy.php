<?php

namespace App\Policies;

use App\Models\Task;
use App\Models\User;

class TaskPolicy
{
    /**
     * Determine if the given task can be updated by the user.
     */
    public function update(User $user, Task $task): bool
    {
        return $user->id === $task->user_id;
    }

    /**
     * Determine if the given task can be deleted by the user.
     */
    public function delete(User $user, Task $task): bool
    {
        return $user->id === $task->user_id;
    }

    /**
     * Allow viewing only own tasks (opsional kalau pakai filtering di controller).
     */
    public function view(User $user, Task $task): bool
    {
        return $user->id === $task->user_id;
    }
}
