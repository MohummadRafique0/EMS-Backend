<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\TaskController;
use App\Http\Controllers\AdminController;


Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');
Route::apiResource('employees', EmployeeController::class);
Route::post('/login', [EmployeeController::class, 'login']);
Route::middleware('auth:api')->get('/dashboard', function () {  
    return response()->json(['message' => 'Welcome to the dashboard!']);
});
Route::middleware('auth:api')->post('/logout', [EmployeeController::class, 'logout']);
Route::get('/admin/employee-task-summary', [AdminController::class, 'employeeTaskSummary']);
Route::apiResource('tasks', TaskController::class);
Route::get('/employee-tasks/{employeeId}', [TaskController::class, 'getTasksByEmployee']);

Route::put('/tasks/{id}/complete', [TaskController::class, 'markAsComplete']);



