<?php

namespace App\Http\Controllers;
use App\Http\Controllers\Controller;

use App\Models\Project;
use App\Models\Task;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use SweetAlert2\Laravel\Swal;
use Throwable;

class TaskController extends Controller
{
    public function create(Project $project): View
    {
        $users = User::orderBy('name')->get();

        return view('tasks.create', [
            'project' => $project,
            'task' => new Task(),
            'users' => $users,
        ]);
    }

    public function store(Request $request, Project $project): RedirectResponse
    {
        $validated = $this->validateTask($request);
        $validated['project_id'] = $project->id;

        try {
            Task::create($validated);

            Swal::success([
                'title' => 'Task Created',
                'text' => 'Task created successfully.',
                'confirmButtonText' => 'OK',
            ]);

            return redirect()->route('projects.show', $project);
        } catch (Throwable $exception) {
            Swal::error([
                'title' => 'Task Create Failed',
                'text' => 'Failed to create task: ' . $exception->getMessage(),
                'confirmButtonText' => 'Close',
            ]);

            return back()->withInput();
        }
    }

    public function edit(Project $project, Task $task): View
    {
        abort_if($task->project_id !== $project->id, 404);

        return view('tasks.edit', [
            'project' => $project,
            'task' => $task,
            'users' => User::orderBy('name')->get(),
        ]);
    }

    public function update(Request $request, Project $project, Task $task): RedirectResponse
    {
        abort_if($task->project_id !== $project->id, 404);

        $validated = $this->validateTask($request);

        try {
            $task->update($validated);

            Swal::success([
                'title' => 'Task Updated',
                'text' => 'Task updated successfully.',
                'confirmButtonText' => 'OK',
            ]);

            return redirect()->route('projects.show', $project);
        } catch (Throwable $exception) {
            Swal::error([
                'title' => 'Task Update Failed',
                'text' => 'Failed to update task: ' . $exception->getMessage(),
                'confirmButtonText' => 'Close',
            ]);

            return back()->withInput();
        }
    }

    public function destroy(Project $project, Task $task): RedirectResponse
    {
        abort_if($task->project_id !== $project->id, 404);

        try {
            $task->delete();

            Swal::success([
                'title' => 'Task Deleted',
                'text' => 'Task deleted successfully.',
                'confirmButtonText' => 'OK',
            ]);

            return redirect()->route('projects.show', $project);
        } catch (Throwable $exception) {
            Swal::error([
                'title' => 'Task Delete Failed',
                'text' => 'Failed to delete task: ' . $exception->getMessage(),
                'confirmButtonText' => 'Close',
            ]);

            return redirect()->route('projects.show', $project);
        }
    }

    private function validateTask(Request $request): array
    {
        return $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'status' => ['required', Rule::in(['pending', 'in-progress', 'completed'])],
            'user_id' => ['required', 'integer', 'exists:users,id'],
        ]);
    }
}
