@php
    $isEdit = $project->exists;
@endphp

<div class="form-grid">
    <label>
        Title
        <input type="text" name="title" value="{{ old('title', $project->title) }}" required maxlength="255">
    </label>

    <label class="full">
        Description
        <textarea name="description" rows="6" required>{{ old('description', $project->description) }}</textarea>
    </label>

    <label>
        Start Date
        <input type="date" name="start_date" value="{{ old('start_date', $project->start_date) }}" required>
    </label>

    <label>
        End Date
        <input type="date" name="end_date" value="{{ old('end_date', $project->end_date) }}" required>
    </label>

    <label>
        Status
        <select name="status" required>
            @foreach (['active', 'completed'] as $status)
                <option value="{{ $status }}" @selected(old('status', $project->status ?: 'active') === $status)>
                    {{ ucfirst($status) }}
                </option>
            @endforeach
        </select>
    </label>
    <div></div>
</div>

<div class="action-row">
    <button class="button primary" type="submit">{{ $isEdit ? 'Update Project' : 'Create Project' }}</button>
    <a class="button secondary" href="{{ route('projects.index') }}">Cancel</a>
</div>
