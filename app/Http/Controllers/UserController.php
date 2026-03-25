<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use SweetAlert2\Laravel\Swal;
use Throwable;

class UserController extends Controller
{
    public function index(): View
    {
        $users = User::withCount('assignedTasks')->orderBy('name')->get();

        return view('users.index', compact('users'));
    }

    public function create(): View
    {
        return view('users.create', [
            'user' => new User(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
        ]);

        try {
            User::create($validated);

            Swal::success([
                'title' => 'User Created',
                'text' => 'User created successfully.',
                'confirmButtonText' => 'OK',
            ]);

            return redirect()->route('users.index');
        } catch (Throwable $exception) {
            Swal::error([
                'title' => 'User Create Failed',
                'text' => 'Failed to create user: ' . $exception->getMessage(),
                'confirmButtonText' => 'Close',
            ]);

            return back()->withInput();
        }
    }
}
