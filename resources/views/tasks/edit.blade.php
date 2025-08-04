@extends('layouts.app')

@section('content')
    <div class="container">
        <h1 class="mb-4">Edit Task</h1>

        {{-- tampilkan error --}}
        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- form --}}
        <form action="{{ route('tasks.update', $task->id) }}" method="POST">
            @csrf
            @method('PUT')

            {{-- Title --}}
            <div class="mb-3">
                <label class="form-label">Title</label>
                <input type="text" name="title" class="form-control" value="{{ old('title', $task->title) }}" required>
            </div>

            {{-- Description --}}
            <div class="mb-3">
                <label class="form-label">Description</label>
                <textarea name="description" class="form-control" rows="4">{{ old('description', $task->description) }}</textarea>
            </div>

            {{-- Deadline --}}
            <div class="mb-3">
                <label class="form-label">Deadline</label>
                <input type="date" name="deadline" class="form-control" value="{{ old('deadline', $task->deadline) }}" required>
            </div>

            {{-- Status --}}
            <div class="mb-3">
                <label class="form-label">Status</label>
                <select name="status" class="form-control" required>
                    <option value="penting" {{ $task->status == 'penting' ? 'selected' : '' }}>Penting Sekali</option>
                    <option value="menengah" {{ $task->status == 'menengah' ? 'selected' : '' }}>Menengah</option>
                    <option value="tidak_penting" {{ $task->status == 'tidak_penting' ? 'selected' : '' }}>Tidak Harus</option>
                </select>
            </div>

            {{-- Assigned to --}}
            @isset($users)
            <div class="mb-3">
                <label class="form-label">Delegasikan ke User</label>
                <select name="assigned_to" class="form-control">
                    <option value="">-- Pilih User --</option>
                    @foreach ($users as $user)
                        <option value="{{ $user->id }}" {{ $task->assigned_to == $user->id ? 'selected' : '' }}>
                            {{ $user->name }}
                        </option>
                    @endforeach
                </select>
            </div>
            @endisset

            {{-- Completed --}}
            <div class="form-check mb-3">
                <input type="checkbox" class="form-check-input" name="is_completed" value="1" {{ $task->is_completed ? 'checked' : '' }}>
                <label class="form-check-label">Completed</label>
            </div>

            {{-- tombol --}}
            <button type="submit" class="btn btn-primary">Update Task</button>
            <a href="{{ route('tasks.index') }}" class="btn btn-secondary">Cancel</a>
        </form>
    </div>
@endsection
