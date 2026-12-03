<?php

namespace Tests\Feature;

use App\Models\Certificate;
use App\Models\Customer;
use App\Models\Expense;
use App\Models\Invoice;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DashboardAnalyticsTest extends TestCase
{
    use RefreshDatabase;

    public function test_dashboard_renders_with_year_half_year_and_month_filters(): void
    {
        $admin = User::factory()->create(['role' => 'admin', 'is_active' => true]);
        $customer = Customer::factory()->create(['name' => 'Analytics Test Client']);

        $year = now()->year;

        Invoice::create([
            'invoice_number' => 'INV-DASH-01',
            'customer_id' => $customer->id,
            'invoice_date' => "{$year}-02-10",
            'subtotal' => 2000,
            'total_amount' => 2000,
            'paid_amount' => 1500,
            'remaining_balance' => 500,
            'payment_status' => 'partial',
            'created_by' => $admin->id,
        ]);

        Invoice::create([
            'invoice_number' => 'INV-DASH-02',
            'customer_id' => $customer->id,
            'invoice_date' => "{$year}-08-15",
            'subtotal' => 3000,
            'total_amount' => 3000,
            'paid_amount' => 3000,
            'remaining_balance' => 0,
            'payment_status' => 'paid',
            'created_by' => $admin->id,
        ]);

        Expense::create([
            'expense_number' => 'EXP-DASH-01',
            'title' => 'Fuel',
            'category' => 'transportation',
            'amount' => 500,
            'expense_date' => "{$year}-02-12",
            'created_by' => $admin->id,
        ]);

        Certificate::create([
            'certificate_number' => 'CERT-DASH-01',
            'customer_id' => $customer->id,
            'equipment_type' => 'crane',
            'equipment_description' => 'Crane 50T',
            'thorough_examination_date' => "{$year}-02-10",
            'next_examination_due_date' => ($year + 1).'-02-10',
            'status' => 'issued',
        ]);

        $this->actingAs($admin);

        // 1. Yearly view (total revenue = 5000)
        $yearRes = $this->get(route('dashboard', ['period' => 'year', 'year' => $year]));
        $yearRes->assertOk();
        $yearRes->assertSee('5,000.00');
        $yearRes->assertSee('Analytics Test Client');

        // 2. Half-year H1 view (revenue = 2000)
        $h1Res = $this->get(route('dashboard', ['period' => 'half_year', 'year' => $year, 'half' => 1]));
        $h1Res->assertOk();
        $h1Res->assertSee('2,000.00');

        // 3. Half-year H2 view (revenue = 3000)
        $h2Res = $this->get(route('dashboard', ['period' => 'half_year', 'year' => $year, 'half' => 2]));
        $h2Res->assertOk();
        $h2Res->assertSee('3,000.00');

        // 4. Monthly view (Feb = 2000, Expenses = 500, Net Profit = 1500)
        $monthRes = $this->get(route('dashboard', ['period' => 'month', 'month' => "{$year}-02"]));
        $monthRes->assertOk();
        $monthRes->assertSee('2,000.00');
        $monthRes->assertSee('1,500.00');
    }
}
