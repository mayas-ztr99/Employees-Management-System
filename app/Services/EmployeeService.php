<?php

namespace App\Services;

use App\Models\Employee;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;

class EmployeeService
{
    public function index(?string $name = null, ?string $position = null)
    {
        $employees = Employee::query();

        if ($name) {

            $employees->where(
                'name',
                'like',
                "%{$name}%"
            );
        }

        if ($position) {

            $employees->where(
                'position',
                'like',
                "%{$position}%"
            );
        }

        return $employees->latest()
            ->get()
            ->map(function ($employee) {

                $employee->image_url =
                    $employee->getFirstMediaUrl('employee_image');

                return $employee;
            });
    }

    public function show(Employee $employee)
    {
        $employee->image_url = $employee->getFirstMediaUrl('employee_image');
        return $employee;
    }

    public function store(array $data, ?UploadedFile $image = null): Employee
    {
        return DB::transaction(function () use ($data, $image) {
            $employee = Employee::create($data);

            if ($image) {
                $employee->addMedia($image)->toMediaCollection('employee_image');
            }

            return $employee->load('media');
        });
    }

    public function update(Employee $employee, array $data, ?UploadedFile $image = null): Employee
    {
        return DB::transaction(function () use ($employee, $data, $image) {
            $employee->update($data);

            if ($image) {
                $employee->clearMediaCollection('employee_image');
                $employee->addMedia($image)->toMediaCollection('employee_image');
            }

            return $employee->load('media');
        });
    }

    public function destroy(Employee $employee): void
    {
        $employee->clearMediaCollection('employee_image');
        $employee->delete();
    }
}
