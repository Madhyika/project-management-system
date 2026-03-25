@extends('layouts.app')

@section('content')
    <section class="panel hero">
        <div>
            <h2>Users</h2>
            <p>Create users here so tasks can be assigned from the task forms.</p>
        </div>
        <a class="button primary" href="{{ route('users.create') }}">Add User</a>
    </section>

    <section class="panel">
        <div class="panel-head">
            <h3>User List</h3>
            <span class="muted">{{ $users->count() }} user(s)</span>
        </div>

        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Assigned Tasks</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($users as $user)
                        <tr>
                            <td>{{ $user->name }}</td>
                            <td>{{ $user->email }}</td>
                            <td>{{ $user->assigned_tasks_count }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="muted">No users found yet.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
@endsection
