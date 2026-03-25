@extends('layouts.app')

@section('content')
    <section class="panel">
        <div class="hero">
            <div>
                <h2>{{ $project->title }}</h2>
                <p>{{ $project->description }}</p>
            </div>
            <div class="action-row">
                <a class="button secondary" href="{{ route('projects.index') }}">Back</a>
                <a class="button secondary" href="{{ route('projects.edit', $project) }}">Edit Project</a>
            </div>
        </div>

        <div class="meta-grid">
            <div class="stat">
                <span class="muted">Timeline</span>
                <strong>{{ $project->start_date }} to {{ $project->end_date }}</strong>
            </div>
            <div class="stat">
                <span class="muted">Status</span>
                <strong><span class="badge {{ $project->status }}">{{ $project->status }}</span></strong>
            </div>
            <div class="stat">
                <span class="muted">Completed</span>
                <strong>{{ $stats['completed'] }}/{{ $stats['total'] }}</strong>
            </div>
        </div>
    </section>

    <section class="layout-grid">
        <div class="panel">
            <div class="panel-head">
                <h3>Tasks</h3>
                <a class="button primary" href="{{ route('projects.tasks.create', $project) }}">Add Task</a>
            </div>

            <form method="get" class="filter-bar">
                <label>
                    Filter Status
                    <select name="status" onchange="this.form.submit()">
                        <option value="">All</option>
                        <option value="pending" @selected($statusFilter === 'pending')>Pending</option>
                        <option value="in-progress" @selected($statusFilter === 'in-progress')>In Progress</option>
                        <option value="completed" @selected($statusFilter === 'completed')>Completed</option>
                    </select>
                </label>
            </form>

            <div class="meta-grid task-stats">
                <div class="stat">
                    <span class="muted">Pending</span>
                    <strong>{{ $stats['pending'] }}</strong>
                </div>
                <div class="stat">
                    <span class="muted">In Progress</span>
                    <strong>{{ $stats['in_progress'] }}</strong>
                </div>
                <div class="stat">
                    <span class="muted">Completed</span>
                    <strong>{{ $stats['completed'] }}</strong>
                </div>
            </div>

            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>Task</th>
                            <th>Status</th>
                            <th>Assigned User</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($project->tasks as $task)
                            <tr>
                                <td>{{ $task->title }}</td>
                                <td><span class="badge {{ $task->status }}">{{ $task->status }}</span></td>
                                <td>
                                    {{ $task->assignedUser?->name ?? 'Unassigned' }}
                                    @if ($task->assignedUser)
                                        <p class="muted compact">{{ $task->assignedUser->email }}</p>
                                    @endif
                                </td>
                                <td>
                                    <div class="action-row">
                                        <a class="button secondary" href="{{ route('projects.tasks.edit', [$project, $task]) }}">Edit</a>
                                        <form method="post" action="{{ route('projects.tasks.destroy', [$project, $task]) }}">
                                            @csrf
                                            @method('DELETE')
                                            <button class="button danger" type="submit" onclick="return confirm('Delete this task?')">Delete</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="muted">No tasks found for this project or selected filter.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <aside class="panel">
            <div class="panel-head">
                <h3>Users</h3>
                <div class="action-row">
                    <span class="muted">{{ $users->count() }} available</span>
                    <a class="button secondary" href="{{ route('users.create') }}">Add User</a>
                </div>
            </div>

            @foreach ($users as $user)
                <div class="user-card">
                    <strong>{{ $user->name }}</strong>
                    <p class="muted compact">{{ $user->email }}</p>
                    <span>{{ $user->assigned_tasks_count }} assigned task(s)</span>
                </div>
            @endforeach
        </aside>
    </section>
@endsection
