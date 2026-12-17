<?php

namespace App\Http\Controllers;

use App\Models\Activity;
use App\Models\Goal;
use App\Models\Task;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class TaskGoalController extends Controller
{
    public function index(Request $request): View
    {
        $userId = Auth::id();
        $filter = $request->input('filter', 'OPEN'); // OPEN, DONE, ALL

        $goals = Goal::where('user_id', $userId)
            ->orderByRaw("FIELD(goal_status, 'IN_PROGRESS', 'NOT_STARTED', 'COMPLETED', 'CANCELLED')")
            ->orderBy('target_date')
            ->get();

        $tasksQuery = Task::with(['goal', 'activity'])
            ->where('user_id', $userId);

        if ($filter === 'OPEN') {
            $tasksQuery->whereIn('task_status', ['TODO', 'DOING']);
        } elseif ($filter === 'DONE') {
            $tasksQuery->where('task_status', 'DONE');
        }

        $tasks = $tasksQuery
            ->orderByRaw("CASE WHEN deadline IS NULL THEN 1 ELSE 0 END, deadline ASC")
            ->orderByRaw("FIELD(priority, 'URGENT', 'HIGH', 'MEDIUM', 'LOW')")
            ->get();

        $recentActivities = Activity::where('user_id', $userId)
            ->orderByDesc('activity_date')
            ->limit(15)
            ->get();

        return view('tasks.index', compact('goals', 'tasks', 'recentActivities', 'filter'));
    }

    // ==================== GOALS ====================

    public function storeGoal(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'goal_title' => ['required', 'string', 'max:180'],
            'goal_domain' => ['required', 'in:WORK,ACADEMIC,PERSONAL,WELLBEING'],
            'target_value' => ['nullable', 'numeric', 'min:0.1'],
            'current_value' => ['nullable', 'numeric', 'min:0'],
            'unit' => ['nullable', 'string', 'max:40'],
            'start_date' => ['required', 'date'],
            'target_date' => ['nullable', 'date', 'after_or_equal:start_date'],
            'goal_description' => ['nullable', 'string', 'max:1000'],
        ]);

        $current = (float) ($validated['current_value'] ?? 0);
        $target = isset($validated['target_value']) ? (float) $validated['target_value'] : null;

        $status = 'NOT_STARTED';
        if ($target && $current >= $target) {
            $status = 'COMPLETED';
        } elseif ($current > 0) {
            $status = 'IN_PROGRESS';
        }

        Goal::create([
            'user_id' => Auth::id(),
            'goal_title' => $validated['goal_title'],
            'goal_description' => $validated['goal_description'] ?? null,
            'goal_domain' => $validated['goal_domain'],
            'target_value' => $target,
            'current_value' => $current,
            'unit' => $validated['unit'] ?? null,
            'start_date' => $validated['start_date'],
            'target_date' => $validated['target_date'] ?? null,
            'goal_status' => $status,
        ]);

        return back()->with('success', 'Goal baru berhasil ditambahkan.');
    }

    public function updateGoalProgress(Request $request, int $id): RedirectResponse
    {
        $validated = $request->validate([
            'current_value' => ['required', 'numeric', 'min:0'],
        ]);

        $goal = Goal::where('user_id', Auth::id())->findOrFail($id);
        $current = (float) $validated['current_value'];

        $status = $goal->goal_status;
        if ($goal->target_value && $current >= $goal->target_value) {
            $status = 'COMPLETED';
        } elseif ($current > 0 && $status === 'NOT_STARTED') {
            $status = 'IN_PROGRESS';
        }

        $goal->update([
            'current_value' => $current,
            'goal_status' => $status,
        ]);

        return back()->with('success', 'Progres goal diperbarui.');
    }

    public function destroyGoal(int $id): RedirectResponse
    {
        Goal::where('user_id', Auth::id())->findOrFail($id)->delete();

        return back()->with('success', 'Goal berhasil dihapus.');
    }

    // ==================== TASKS ====================

    public function storeTask(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'task_title' => ['required', 'string', 'max:180'],
            'task_domain' => ['required', 'in:WORK,ACADEMIC,PERSONAL'],
            'priority' => ['required', 'in:LOW,MEDIUM,HIGH,URGENT'],
            'goal_id' => ['nullable', 'integer', 'exists:goals,goal_id'],
            'activity_id' => ['nullable', 'integer', 'exists:activities,activity_id'],
            'estimated_effort_minutes' => ['nullable', 'integer', 'min:5', 'max:2880'],
            'deadline' => ['nullable', 'date'],
            'task_description' => ['nullable', 'string', 'max:1000'],
        ]);

        Task::create([
            'user_id' => Auth::id(),
            'goal_id' => $validated['goal_id'] ?? null,
            'activity_id' => $validated['activity_id'] ?? null,
            'task_title' => $validated['task_title'],
            'task_description' => $validated['task_description'] ?? null,
            'task_domain' => $validated['task_domain'],
            'priority' => $validated['priority'],
            'estimated_effort_minutes' => $validated['estimated_effort_minutes'] ?? null,
            'deadline' => $validated['deadline'] ?? null,
            'task_status' => 'TODO',
            'completion_percentage' => 0,
        ]);

        return back()->with('success', 'Tugas baru berhasil ditambahkan.');
    }

    public function updateTaskProgress(Request $request, int $id): RedirectResponse
    {
        $validated = $request->validate([
            'completion_percentage' => ['required', 'integer', 'min:0', 'max:100'],
            'task_status' => ['nullable', 'in:TODO,DOING,DONE,CANCELLED'],
        ]);

        $task = Task::where('user_id', Auth::id())->findOrFail($id);
        $pct = (int) $validated['completion_percentage'];
        $status = $validated['task_status'] ?? $task->task_status;

        if ($pct === 100 || $status === 'DONE') {
            $pct = 100;
            $status = 'DONE';
            $completedAt = $task->completed_at ?? now();
        } elseif ($pct > 0 && $status === 'TODO') {
            $status = 'DOING';
            $completedAt = null;
        } else {
            $completedAt = null;
        }

        $task->update([
            'completion_percentage' => $pct,
            'task_status' => $status,
            'completed_at' => $completedAt,
        ]);

        return back()->with('success', 'Progres tugas berhasil diperbarui.');
    }

    public function destroyTask(int $id): RedirectResponse
    {
        Task::where('user_id', Auth::id())->findOrFail($id)->delete();

        return back()->with('success', 'Tugas berhasil dihapus.');
    }
}