<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class EmployeeController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $employees = Employee::all(); 
        return response()->json($employees);
    }


    /**
     * Store a newly created resource in storage.
     */
   public function store(Request $request)
{
    $request->validate([
        'name' => 'required|string',
        'email' => 'required|email',
        'position' => 'required|string',
        'password' => 'required|string|min:6',
        'api_token' => Str::random(60),
    ]);

    $employee = Employee::create([
        'name' => $request->input('name'),
        'email' => $request->input('email'),
        'position' => $request->input('position'),
        'password' => Hash::make($request->input('password')),
        'api_token' => Str::random(60),
    ]);

    return response()->json($employee, 201);
}


    /**
     * Display the specified resource.
     */
    public function show(Employee $employee , $id)
    {
        //
     return Employee ::findOrFail($id);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Employee $employee)
    {
        //

    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Employee $employee ,$id)
    {
        //
        $employee = Employee::findOrFail($id);
        $employee -> update($request->all());
        return $employee;
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Employee $employee, $id)
    {
        //
        return Employee::destroy($id);
    }
    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
           
        ]);

        $employee = Employee::where('email', $request->email)->first();

        if (!$employee || !Hash::check($request->password, $employee->password)) {
            return response()->json(['message' => 'Invalid credentials'], 401);
        }
        $token = Str::random(60);
        $employee->api_token = $token;
        $employee->save();

        // You can return user data (without password)
        return response()->json([
            'message' => 'Login successful',
            'user' => [
                'id' => $employee->id,
                'name' => $employee->name,
                'email' => $employee->email,
                'position' => $employee->position,
                'role' => $employee->role,
                'token' => $token,
            ]
        ]);

    }
    public function logout(Request $request)
    {
        $user = $request->user(); // Get the currently authenticated employee

        if ($user) {
            $user->api_token = null; // Clear the token
            $user->save();

            return response()->json(['message' => 'Logout successful']);
        }

        return response()->json(['message' => 'Not authenticated'], 401);
    }

}
