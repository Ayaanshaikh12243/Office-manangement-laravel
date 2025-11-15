<?php

namespace App\Http\Controllers;

use App\Models\Company;
use App\Models\Employee;
use Illuminate\Http\Request;

class EmployeeController extends Controller
{
    public function index(Request $request)
    {
        $companies = Company::orderBy('name')->get();

        $employeesQuery = Employee::with(['company', 'manager'])
            ->orderBy('first_name')
            ->orderBy('last_name');

        if ($request->filled('company_id')) {
            $employeesQuery->where('company_id', $request->company_id);
        }

        $employees = $employeesQuery->get();

        return view('employees.index', compact('employees', 'companies'));
    }

    public function create()
    {
        $companies = Company::orderBy('name')->get();
        $employees = Employee::orderBy('first_name')->orderBy('last_name')->get();

        return view('employees.create', compact('companies', 'employees'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'first_name' => ['required', 'string', 'max:255'],
            'last_name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:employees,email'],
            'phone' => ['nullable', 'string', 'max:50'],
            'company_id' => ['required', 'exists:companies,id'],
            'manager_id' => ['nullable', 'exists:employees,id'],
            'country' => ['nullable', 'string', 'max:255'],
            'state' => ['nullable', 'string', 'max:255'],
            'city' => ['nullable', 'string', 'max:255'],
        ]);

        Employee::create($validated);

        return redirect()->route('employees.index')
            ->with('success', 'Employee created successfully.');
    }

    public function edit(Employee $employee)
    {
        $companies = Company::orderBy('name')->get();
        $employees = Employee::where('id', '!=', $employee->id)
            ->orderBy('first_name')
            ->orderBy('last_name')
            ->get();

        return view('employees.edit', compact('employee', 'companies', 'employees'));
    }

    public function update(Request $request, Employee $employee)
    {
        $validated = $request->validate([
            'first_name' => ['required', 'string', 'max:255'],
            'last_name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:employees,email,' . $employee->id],
            'phone' => ['nullable', 'string', 'max:50'],
            'company_id' => ['required', 'exists:companies,id'],
            'manager_id' => ['nullable', 'exists:employees,id'],
            'country' => ['nullable', 'string', 'max:255'],
            'state' => ['nullable', 'string', 'max:255'],
            'city' => ['nullable', 'string', 'max:255'],
        ]);

        $employee->update($validated);

        return redirect()->route('employees.index')
            ->with('success', 'Employee updated successfully.');
    }

    public function destroy(Employee $employee)
    {
        $employee->delete();

        return redirect()->route('employees.index')
            ->with('success', 'Employee deleted successfully.');
    }
}
