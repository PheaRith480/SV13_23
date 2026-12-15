<?php

namespace App\Http\Controllers;

use App\Models\EmployeeModel;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class EmployeeController extends Controller
{
    public function index()
    {
        return response()->json([
            'message' => 'Employees  successfully.',
            'statuscode' => 200,
            'data' => EmployeeModel::all(),
        ], 200);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'employeename' => ['required', 'string', 'max:255'],
            'code' => ['required', 'string', 'max:255', Rule::unique('employeetbl', 'code')],
            'gender' => ['required', 'string', 'max:255'],
            'positionid' => ['required', 'integer', 'exists:positiontbl,positionid'],
        ]);

        $employee = EmployeeModel::create($validated);

        return response()->json([
            'message' => 'Employee created successfully.',
            'statuscode' => 201,
            'data' => $employee,
        ], 201);
    }

    public function show(EmployeeModel $employee)
    {
        return response()->json([
            'message' => 'Employee  successfully.',
            'statuscode' => 200,
            'data' => $employee,
        ], 200);
    }

    public function update(Request $request, EmployeeModel $employee)
    {
        $validated = $request->validate([
            'employeename' => ['sometimes', 'required', 'string', 'max:255'],
            'code' => [
                'sometimes',
                'required',
                'string',
                'max:255',
                Rule::unique('employeetbl', 'code')->ignore($employee->getKey(), 'empid'),
            ],
            'gender' => ['sometimes', 'required', 'string', 'max:255'],
            'positionid' => ['sometimes', 'required', 'integer', 'exists:positiontbl,positionid'],
        ]);

        $employee->update($validated);

        return response()->json([
            'message' => 'Employee updated successfully.',
            'statuscode' => 200,
            'data' => $employee,
        ], 200);
    }

    public function destroy(EmployeeModel $employee)
    {
        $employee->delete();

        return response()->json([
            'message' => 'Employee successfully.',
            'statuscode' => 200,
            'data' => null,
        ], 200);
    }
}
