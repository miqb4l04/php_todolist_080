<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Task extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'description',
        'priority',
        'deadline',
        'status',
        'is_completed',
        'user_id',       // pembuat tugas
        'assigned_to'    // penerima tugas (delegasi)
    ];

    /**
     * Relasi ke user yang membuat tugas
     */
    // app/Models/Task.php
public function user() {
    return $this->belongsTo(User::class, 'user_id');
}

public function assignedTo() {
    return $this->belongsTo(User::class, 'assigned_to');
}



}
