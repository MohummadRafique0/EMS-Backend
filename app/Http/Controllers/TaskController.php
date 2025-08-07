<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return Task::with('employee')->get();
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required',
            'employee_id' => 'required|exists:employees,id',
            'status' => 'in:pending,in_progress,completed',
        ]);
        return Task::create($request->all());
    }

    public function show($id)
    {
        return Task::with('employee')->findOrFail($id);
    }

    public function update(Request $request, $id)
    {
        $task = Task::findOrFail($id);
        $task->update($request->all());
        return $task;
    }

    public function destroy($id)
    {
        return Task::destroy($id);
    }
    public function getTasksByEmployee($id)
    {
        $tasks = Task::where('employee_id', $id)->get();

        return response()->json($tasks);
    }
    public function markAsComplete($id)
    {
        $task = Task::findOrFail($id);
        $task->status = 'completed';
        $task->save();

        return response()->json(['message' => 'Task marked as completed.']);
    }

}
