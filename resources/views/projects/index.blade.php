@extends('layouts.app')

@section('content')
    <section class="panel hero">
        <div>
            <h2>Projects</h2>
            <p>Manage project schedules, tasks, and assigned users from a single dashboard.</p>
        </div>
        <a class="button primary" href="{{ route('projects.create') }}">Add Project</a>
    </section>

    <section class="panel">
        <div class="panel-head">
            <h3>Project List</h3>
            <span class="muted">{{ $projects->count() }} project(s)</span>
        </div>

        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Title</th>
                        <th>Dates</th>
                        <th>Status</th>
                        <th>Tasks</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($projects as $project)
                        <tr>
                            <td>
                                <strong>{{ $project->title }}</strong>
                                <p class="muted compact">{{ \Illuminate\Support\Str::limit($project->description, 90) }}</p>
                            </td>
                            <td>{{ $project->start_date }} to {{ $project->end_date }}</td>
                            <td><span class="badge {{ $project->status }}">{{ $project->status }}</span></td>
                            <td>{{ $project->completed_tasks_count }}/{{ $project->tasks_count }} completed</td>
                            <td>
                                <div class="action-row">
                                    <a class="button secondary" href="{{ route('projects.show', $project) }}">View</a>
                                    <a class="button secondary" href="{{ route('projects.edit', $project) }}">Edit</a>
                                    <form method="post" action="{{ route('projects.destroy', $project) }}">
                                        @csrf
                                        @method('DELETE')
                                        <button class="button danger" type="submit" onclick="return confirm('Delete this project and its tasks?')">Delete</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="muted">No projects found yet.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
@endsection
