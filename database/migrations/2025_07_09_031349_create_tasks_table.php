<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('tasks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade'); // Pembuat tugas
            $table->foreignId('assigned_to')->nullable()->constrained('users')->nullOnDelete(); // Tugas didelegasikan ke user lain
            $table->string('title');
            $table->text('description')->nullable();
            $table->date('deadline'); // Jatuh tempo
            $table->enum('status', ['penting', 'menengah', 'tidak_penting'])->default('menengah');
            $table->boolean('is_completed')->default(false); // Status selesai
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tasks');
    }
};
