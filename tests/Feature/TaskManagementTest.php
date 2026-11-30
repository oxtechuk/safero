<?php

namespace Tests\Feature;

use App\Models\Customer;
use App\Models\InspectionTask;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TaskManagementTest extends TestCase
{
    use RefreshDatabase;

    private function createTask(Customer $customer, array $overrides = []): InspectionTask
    {
        static $counter = 1;

        return InspectionTask::create(array_merge([
            'task_number' => 'TSK-TEST-'.str_pad((string) $counter++, 4, '0', STR_PAD_LEFT),
            'title_ar' => 'مهمة فحص اختبارية',
            'title_en' => 'Test Inspection Task',
            'customer_id' => $customer->id,
            'equipment_type' => 'crane',
            'status' => 'scheduled',
            'priority' => 'normal',
            'scheduled_date' => now()->toDateString(),
        ], $overrides));
    }

    public function test_tasks_index_defaults_to_current_month_and_filters_by_period(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $customer = Customer::factory()->create();

        $currentMonthTask = $this->createTask($customer, [
            'task_number' => 'TSK-CUR-0001',
            'scheduled_date' => now()->startOfMonth()->addDays(2)->toDateString(),
        ]);

        $previousMonthTask = $this->createTask($customer, [
            'task_number' => 'TSK-PREV-0002',
            'scheduled_date' => now()->subMonth()->startOfMonth()->addDays(2)->toDateString(),
        ]);

        $previousYearTask = $this->createTask($customer, [
            'task_number' => 'TSK-OLD-0003',
            'scheduled_date' => now()->subYear()->toDateString(),
        ]);

        // Default request should filter to current month only
        $response = $this->actingAs($admin)->get(route('tasks.index'));
        $response->assertOk();
        $response->assertSee($currentMonthTask->task_number);
        $response->assertDontSee($previousMonthTask->task_number);
        $response->assertDontSee($previousYearTask->task_number);

        // Selecting previous month should show previous month task
        $prevMonth = now()->subMonth()->format('Y-m');
        $monthResponse = $this->actingAs($admin)->get(route('tasks.index', [
            'period' => 'month',
            'month' => $prevMonth,
        ]));
        $monthResponse->assertOk();
        $monthResponse->assertSee($previousMonthTask->task_number);
        $monthResponse->assertDontSee($currentMonthTask->task_number);

        // Selecting year should include current year tasks (currentMonthTask, and if prevMonth is same year, it too) and exclude previousYearTask
        $yearResponse = $this->actingAs($admin)->get(route('tasks.index', ['period' => 'year']));
        $yearResponse->assertOk();
        $yearResponse->assertSee($currentMonthTask->task_number);
        $yearResponse->assertDontSee($previousYearTask->task_number);

        // Selecting all should show all tasks
        $allResponse = $this->actingAs($admin)->get(route('tasks.index', ['period' => 'all']));
        $allResponse->assertOk();
        $allResponse->assertSee($currentMonthTask->task_number);
        $allResponse->assertSee($previousMonthTask->task_number);
        $allResponse->assertSee($previousYearTask->task_number);
    }

    public function test_task_status_can_be_updated_via_json_and_form(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $customer = Customer::factory()->create();
        $task = $this->createTask($customer, ['status' => 'scheduled']);

        // JSON drag-and-drop request
        $jsonResponse = $this->actingAs($admin)->patchJson(route('tasks.update_status', $task), [
            'status' => 'in_progress',
        ]);
        $jsonResponse->assertOk()->assertJson([
            'success' => true,
            'status' => 'in_progress',
        ]);
        $this->assertDatabaseHas('inspection_tasks', [
            'id' => $task->id,
            'status' => 'in_progress',
        ]);

        // Standard form redirect request
        $formResponse = $this->actingAs($admin)->patch(route('tasks.update_status', $task), [
            'status' => 'completed',
        ]);
        $formResponse->assertRedirect();
        $this->assertDatabaseHas('inspection_tasks', [
            'id' => $task->id,
            'status' => 'completed',
        ]);
    }

    public function test_only_admin_can_delete_tasks(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $inspector = User::factory()->create(['role' => 'inspector']);
        $customer = Customer::factory()->create();
        $task = $this->createTask($customer);

        // Non-admin receives 403
        $forbiddenResponse = $this->actingAs($inspector)->delete(route('tasks.destroy', $task));
        $forbiddenResponse->assertForbidden();
        $this->assertDatabaseHas('inspection_tasks', ['id' => $task->id]);

        // Admin can delete
        $adminResponse = $this->actingAs($admin)->delete(route('tasks.destroy', $task));
        $adminResponse->assertRedirect(route('tasks.index'));
        $this->assertDatabaseMissing('inspection_tasks', ['id' => $task->id]);
    }
}
