<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class TaskController extends Controller
{
    public function index(): View
    {
        $tasks = Task::query()
            ->where('user_id', Auth::id())
            ->orderBy('is_done')
            ->orderByDesc('created_at')
            ->get();

        return view('tasks.index', compact('tasks'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'due_date' => ['nullable', 'date'],
        ]);

        Task::create([
            'user_id' => Auth::id(),
            'title' => $validated['title'],
            'due_date' => $validated['due_date'] ?? null,
            'is_done' => false,
        ]);

        return redirect()->route('tasks.index');
    }

    public function toggle(Task $task): RedirectResponse
    {
        $this->authorizeTaskOwner($task);

        $task->update([
            'is_done' => ! $task->is_done,
        ]);

        return redirect()->route('tasks.index');
    }

    public function destroy(Task $task): RedirectResponse
    {
        $this->authorizeTaskOwner($task);

        $task->delete();

        return redirect()->route('tasks.index');
    }

    private function authorizeTaskOwner(Task $task): void
    {
        abort_if($task->user_id !== Auth::id(), 403);
    }
}
