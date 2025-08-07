<?php

namespace App\Http\Controllers;
use App\Models\Employee;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function employeeTaskSummary()
{
        $employees = Employee::with('tasks')
            ->where('id', '>=', 2) // ✅ Only employees with ID 2 or higher
            ->get();

    $summary = $employees->map(function ($employee) {
        return [
            'employee_id' => $employee->id,
            'employee_name' => $employee->name,
            'total_tasks' => $employee->tasks->count(),
            'pending' => $employee->tasks->where('status', 'pending')->count(),
            'in_progress' => $employee->tasks->where('status', 'in_progress')->count(),
            'completed' => $employee->tasks->where('status', 'completed')->count(),
        ];
    });

    return response()->json($summary);
}}
