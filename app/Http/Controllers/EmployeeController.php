<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\Department;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class EmployeeController extends Controller
{
    public function index()
    {
        $employees = Employee::with('department')
            ->orderBy('created_at', 'desc')
            ->paginate(10);
        
        $departments = Department::all();
        
        return view('pegawai.index', compact('employees', 'departments'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nip' => 'required|unique:employees,nip',
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:employees,email',
            'phone' => 'nullable|string|max:20',
            'department_id' => 'required|exists:departments,id',
            'position' => 'required|string|max:255',
            'join_date' => 'nullable|date',
            'status' => 'required|in:active,inactive',
            'address' => 'nullable|string',
            'photo' => 'nullable|image|max:2048',
            'password' => 'nullable|string|min:6'
        ]);

        if ($request->hasFile('photo')) {
            $validated['photo'] = $request->file('photo')->store('employees', 'public');
        }

        // Set default password if not provided
        $password = $request->filled('password') ? $request->password : '123456';
        $validated['password'] = Hash::make($password);
        $validated['plain_password'] = $password; // Store plain password for display

        $employee = Employee::create($validated);

        // Create user account
        User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($password),
            'role' => 'employee',
            'employee_id' => $employee->id
        ]);

        return redirect()->route('employees.index')
            ->with('success', 'Pegawai berhasil ditambahkan dengan password: ' . $password);
    }

    public function show(Employee $employee)
    {
        return response()->json($employee->load('department'));
    }

    public function update(Request $request, Employee $employee)
    {
        $validated = $request->validate([
            'nip' => 'required|unique:employees,nip,' . $employee->id,
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:employees,email,' . $employee->id,
            'phone' => 'nullable|string|max:20',
            'department_id' => 'required|exists:departments,id',
            'position' => 'required|string|max:255',
            'join_date' => 'nullable|date',
            'status' => 'required|in:active,inactive',
            'address' => 'nullable|string',
            'photo' => 'nullable|image|max:2048',
            'password' => 'nullable|string|min:6'
        ]);

        if ($request->hasFile('photo')) {
            // Delete old photo
            if ($employee->photo) {
                Storage::disk('public')->delete($employee->photo);
            }
            $validated['photo'] = $request->file('photo')->store('employees', 'public');
        }

        // Update password if provided
        if ($request->filled('password')) {
            $validated['password'] = Hash::make($request->password);
            $validated['plain_password'] = $request->password;
            
            // Update user account password
            if ($employee->user) {
                $employee->user->update([
                    'password' => Hash::make($request->password)
                ]);
            }
        }

        $employee->update($validated);

        // Update user account
        if ($employee->user) {
            $employee->user->update([
                'name' => $validated['name'],
                'email' => $validated['email']
            ]);
        }

        return redirect()->route('employees.index')
            ->with('success', 'Data pegawai berhasil diperbarui');
    }

    public function destroy(Employee $employee)
    {
        // Delete photo
        if ($employee->photo) {
            Storage::disk('public')->delete($employee->photo);
        }

        // Delete user account
        if ($employee->user) {
            $employee->user->delete();
        }

        $employee->delete();

        return redirect()->route('employees.index')
            ->with('success', 'Pegawai berhasil dihapus');
    }
}