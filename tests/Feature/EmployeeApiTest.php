<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class EmployeeApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_employee_crud_api(): void
    {
        $positionId = DB::table('positiontbl')->value('positionid');

        if (! $positionId) {
            $positionId = DB::table('positiontbl')->insertGetId([
                'position_name' => 'API Test Position',
                'depid' => 1,
            ], 'positionid');
        }

        $code = 'EMPLOYEE_API_TEST_'.uniqid();

        $createResponse = $this->postJson('/api/employees', [
            'employeename' => 'API Test Employee',
            'code' => $code,
            'gender' => 'Female',
            'positionid' => $positionId,
        ]);

        $createResponse->assertCreated();
        $createResponse->assertJson([
            'message' => 'Employee created successfully.',
            'statuscode' => 201,
        ]);
        $employeeId = $createResponse->json('data.empid');

        $this->putJson("/api/employees/{$employeeId}", [
            'employeename' => 'API Test Employee Updated',
        ])->assertOk()
            ->assertJson([
                'message' => 'Employee updated successfully.',
                'statuscode' => 200,
                'data' => [
                    'employeename' => 'API Test Employee Updated',
                ],
            ]);

        $this->getJson("/api/employees/{$employeeId}")
            ->assertOk()
            ->assertJson([
                'message' => 'Employee retrieved successfully.',
                'statuscode' => 200,
                'data' => [
                    'employeename' => 'API Test Employee Updated',
                ],
            ]);

        $this->deleteJson("/api/employees/{$employeeId}")
            ->assertOk()
            ->assertJson([
                'message' => 'Employee deleted successfully.',
                'statuscode' => 200,
                'data' => null,
            ]);

        $this->assertDatabaseMissing('employeetbl', ['empid' => $employeeId]);
    }
}
