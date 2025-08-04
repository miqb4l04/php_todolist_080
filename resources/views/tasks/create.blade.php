@extends('layouts.app')

@section('content')
    <h1 class="mb-4">Add New Task</h1>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('tasks.store') }}" method="POST">
        @csrf

        <!-- Title -->
        <div class="mb-3">
            <label class="form-label">Title</label>
            <input type="text" name="title" class="form-control" value="{{ old('title') }}" required>
        </div>

        <!-- Description -->
        <div class="mb-3">
            <label class="form-label">Description</label>
            <textarea name="description" class="form-control">{{ old('description') }}</textarea>
        </div>

        <!-- Deadline -->
        <div class="mb-3">
            <label class="form-label">Deadline</label>
            <input type="date" name="deadline" class="form-control" value="{{ old('deadline') }}" required>
        </div>

        <!-- Priority -->
        <div class="mb-3">
            <label class="form-label">Priority</label>
            <select name="priority" class="form-control" required>
                <option value="">-- Pilih Prioritas --</option>
                <option value="high" {{ old('priority') == 'high' ? 'selected' : '' }}>Penting</option>
                <option value="medium" {{ old('priority') == 'medium' ? 'selected' : '' }}>Menengah</option>
                <option value="low" {{ old('priority') == 'low' ? 'selected' : '' }}>Tidak Harus</option>
            </select>
        </div>

        <!-- Status -->
        <div class="mb-3">
            <label class="form-label">Status</label>
            <select name="status" class="form-control" required>
                <option value="">-- Pilih Status --</option>
                <option value="pending" {{ old('status') == 'pending' ? 'selected' : '' }}>Belum Dikerjakan</option>
                <option value="in_progress" {{ old('status') == 'in_progress' ? 'selected' : '' }}>Sedang Dikerjakan</option>
                <option value="completed" {{ old('status') == 'completed' ? 'selected' : '' }}>Selesai</option>
            </select>
        </div>

        <!-- Assigned to (optional, multi-user delegation) -->
        @isset($users)
        <div class="mb-3">
            <label class="form-label">Delegasikan ke User</label>
            <select name="assigned_to" class="form-control">
                <option value="">-- Pilih User --</option>
                @foreach ($users as $user)
                    <option value="{{ $user->id }}" {{ old('assigned_to') == $user->id ? 'selected' : '' }}>
                        {{ $user->name }}
                    </option>
                @endforeach
            </select>
        </div>
        @endisset

        <!-- Submit -->
        <button type="submit" class="btn btn-success">Save Task</button>
        <a href="{{ route('tasks.index') }}" class="btn btn-secondary">Cancel</a>
    </form>
@endsection
