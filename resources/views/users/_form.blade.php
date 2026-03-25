<div class="form-grid">
    <label>
        Name
        <input type="text" name="name" value="{{ old('name', $user->name) }}" required maxlength="255">
    </label>

    <label>
        Email
        <input type="email" name="email" value="{{ old('email', $user->email) }}" required maxlength="255">
    </label>
</div>

<div class="action-row">
    <button class="button primary" type="submit">Create User</button>
    <a class="button secondary" href="{{ route('users.index') }}">Cancel</a>
</div>
