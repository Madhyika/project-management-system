<?php

namespace App\Http\Controllers;
use App\Http\Controllers\Controller;

use App\Models\Project;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use SweetAlert2\Laravel\Swal;
use Throwable;

class ProjectController extends Controller
{
    public function index(): View
    {
        $projects = Project::withCount([
            'tasks',
            'tasks as completed_tasks_count' => fn ($query) => $query->where('status', 'completed'),
        ])->latest('id')->get();

        return view('projects.index', compact('projects'));
    }

    public function create(): View
    {
        return view('projects.create', ['project' => new Project()]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateProject($request);

        try {
            Project::create($validated);

            Swal::success([
                'title' => 'Project Created',
                'text' => 'Project created successfully.',
                'confirmButtonText' => 'OK',
            ]);

            return redirect()->route('projects.index');
        } catch (Throwable $exception) {
            Swal::error([
                'title' => 'Project Create Failed',
                'text' => 'Failed to create project: ' . $exception->getMessage(),
                'confirmButtonText' => 'Close',
            ]);

            return back()->withInput();
        }
    }

    public function show(Request $request, Project $project): View
    {
        $statusFilter = $request->string('status')->toString();
        $allowedStatuses = ['pending', 'in-progress', 'completed'];

        if (!in_array($statusFilter, $allowedStatuses, true)) {
            $statusFilter = '';
        }

        $project->load([
            'tasks' => fn ($query) => $query
                ->with('assignedUser')
                ->when($statusFilter, fn ($subQuery) => $subQuery->where('status', $statusFilter))
                ->latest('id'),
        ]);

        $stats = [
            'total' => $project->tasks()->count(),
            'pending' => $project->tasks()->where('status', 'pending')->count(),
            'in_progress' => $project->tasks()->where('status', 'in-progress')->count(),
            'completed' => $project->tasks()->where('status', 'completed')->count(),
        ];

        $users = User::withCount('assignedTasks')->orderBy('name')->get();

        return view('projects.show', compact('project', 'statusFilter', 'stats', 'users'));
    }

    public function edit(Project $project): View
    {
        return view('projects.edit', compact('project'));
    }

    public function update(Request $request, Project $project): RedirectResponse
    {
        $validated = $this->validateProject($request);

        try {
            $project->update($validated);

            Swal::success([
                'title' => 'Project Updated',
                'text' => 'Project updated successfully.',
                'confirmButtonText' => 'OK',
            ]);

            return redirect()->route('projects.index');
        } catch (Throwable $exception) {
            Swal::error([
                'title' => 'Project Update Failed',
                'text' => 'Failed to update project: ' . $exception->getMessage(),
                'confirmButtonText' => 'Close',
            ]);

            return back()->withInput();
        }
    }

    public function destroy(Project $project): RedirectResponse
    {
        try {
            $project->delete();

            Swal::success([
                'title' => 'Project Deleted',
                'text' => 'Project deleted successfully.',
                'confirmButtonText' => 'OK',
            ]);

            return redirect()->route('projects.index');
        } catch (Throwable $exception) {
            Swal::error([
                'title' => 'Project Delete Failed',
                'text' => 'Failed to delete project: ' . $exception->getMessage(),
                'confirmButtonText' => 'Close',
            ]);

            return redirect()->route('projects.index');
        }
    }

    private function validateProject(Request $request): array
    {
        return $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'start_date' => ['required', 'date'],
            'end_date' => ['required', 'date', 'after_or_equal:start_date'],
            'status' => ['required', 'in:active,completed'],
        ]);
    }
}
