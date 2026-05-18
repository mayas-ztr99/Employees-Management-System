<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreEmployeeRequest;
use App\Http\Requests\UpdateEmployeeRequest;
use App\Models\Employee;
use App\Services\EmployeeService;
use App\Traits\ApiResponseTrait;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Throwable;

class EmployeeController extends Controller
{
    use ApiResponseTrait;

    public function __construct(private EmployeeService $employeeService)
    {
    }

    public function index(Request $request): JsonResponse
    {
        try {
            $employees = $this->employeeService->index($request->name, $request->position);

            return $this->successResponse('Employees retrieved successfully', $employees);
        } catch (Throwable $e) {
            return $this->errorResponse('Failed to retrieve employees', $e->getMessage(), 500);
        }
    }

    public function show(Employee $employee): JsonResponse
    {
        try {
            $employee = $this->employeeService->show($employee);

            return $this->successResponse('Employee retrieved successfully', $employee);
        } catch (Throwable $e) {
            return $this->errorResponse('Failed to retrieve employee', $e->getMessage(), 500);
        }
    }

    public function store(StoreEmployeeRequest $request): JsonResponse
    {
        try {
            $employee = $this->employeeService->store(
                $request->validated(),
                $request->file('image')
            );

            return $this->successResponse('Employee created successfully', $employee, 201);
        } catch (Throwable $e) {
            return $this->errorResponse('Failed to create employee', $e->getMessage(), 500);
        }
    }

    public function update(UpdateEmployeeRequest $request, Employee $employee): JsonResponse
    {
        try {
            $employee = $this->employeeService->update(
                $employee,
                $request->validated(),
                $request->file('image')
            );

            return $this->successResponse('Employee updated successfully', $employee);
        } catch (Throwable $e) {
            return $this->errorResponse('Failed to update employee', $e->getMessage(), 500);
        }
    }

    public function destroy(Employee $employee): JsonResponse
    {
        try {
            $this->employeeService->destroy($employee);

            return $this->successResponse('Employee deleted successfully');
        } catch (Throwable $e) {
            return $this->errorResponse('Failed to delete employee', $e->getMessage(), 500);
        }
    }
}
