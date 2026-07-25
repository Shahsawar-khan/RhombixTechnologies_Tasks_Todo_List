@extends('layouts.app')

@section('title', 'Todo List')

@section('content')

<div class="container">

    <div class="todo-card">

        <h1>To-Do List</h1>

        <p>Manage your daily tasks efficiently.</p>

        @if(session('success'))

        <div class="success-message">

            {{ session('success') }}

        </div>

@endif

        <form
    action="{{ isset($task) ? route('tasks.update', $task->id) : route('tasks.store') }}"
    method="POST"
    class="task-form">

    @csrf

    @if(isset($task))
        @method('PUT')
    @endif

    <input
        type="text"
        name="title"
        class="task-input"
        placeholder="Enter your task..."
        value="{{ old('title', $task->title ?? '') }}">

    <button
        type="submit"
        class="add-btn">

        {{ isset($task) ? 'Update Task' : 'Add Task' }}

    </button>

</form>

<div class="task-list">

    @forelse($tasks as $task)

        <div class="task-item">

            <span>{{ $task->title }}</span>

            <div class="task-actions">

                <a href="{{ route('tasks.edit', $task->id) }}" class="edit-btn">
                    Edit
                </a>

                <form
                    action="{{ route('tasks.destroy', $task->id) }}"
                    method="POST"
                    onsubmit="return confirm('Are you sure you want to delete this task?')">

                    @csrf
                    @method('DELETE')

                    <button
                        type="submit"
                        class="delete-btn">

                        Delete

                    </button>

                </form>

            </div>

        </div>

    @empty

        <div class="empty-state">

    <h3>No Tasks Found</h3>

    <p>Add your first task using the form above.</p>

</div>

    @endforelse

</div>

@endsection