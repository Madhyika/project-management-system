<div class="form-grid">
    <label class="full">
        Title
        <input type="text" name="title" value="{{ old('title', $task->title) }}" required maxlength="255">
    </label>

    <label>
        Status
        <select name="status" required>
            @foreach (['pending', 'in-progress', 'completed'] as $status)
                <option value="{{ $status }}" @selected(old('status', $task->status ?: 'pending') === $status)>
                    {{ ucfirst($status) }}
                </option>
            @endforeach
        </select>
    </label>

    <label>
        Assign User
        <select name="user_id" required>
            <option value="">Select User</option>
            @foreach ($users as $user)
                <option value="{{ $user->id }}" @selected((string) old('user_id', $task->user_id) === (string) $user->id)>
                    {{ $user->name }} ({{ $user->email }})
                </option>
            @endforeach
        </select>
    </label>
    <div></div>
</div>

<div class="action-row">
    <button class="button primary" type="submit">{{ $task->exists ? 'Update Task' : 'Create Task' }}</button>
    <a class="button secondary" href="{{ route('projects.show', $project) }}">Cancel</a>
</div>
