<?php

namespace Tests\Feature;

use App\Models\Certificate;
use App\Models\Customer;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthorizationSecurityTest extends TestCase
{
    use RefreshDatabase;

    public function test_regular_user_cannot_access_admin_routes(): void
    {
        $inspector = User::factory()->create([
            'role' => 'inspector',
            'is_active' => true,
        ]);

        $this->actingAs($inspector);

        $this->get(route('users.index'))->assertForbidden();
        $this->get(route('users.create'))->assertForbidden();
        $this->post(route('users.store'), [
            'name' => 'Hacker',
            'email' => 'hacker@example.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ])->assertForbidden();

        $this->get(route('roles.index'))->assertForbidden();
        $this->get(route('settings.index'))->assertForbidden();
        $this->post(route('settings.update'), [])->assertForbidden();
        $this->post(route('settings.invite_user'), [])->assertForbidden();
        $this->get(route('certificate-templates.index'))->assertForbidden();
        $this->get(route('expenses.index'))->assertForbidden();
        $this->get(route('reports.index'))->assertForbidden();

        // Regular user can still access standard apps launcher
        $this->get(route('apps'))->assertOk();
    }

    public function test_regular_user_without_delete_permission_cannot_delete_records(): void
    {
        $inspector = User::factory()->create([
            'role' => 'inspector',
            'is_active' => true,
        ]);

        $customer = Customer::create([
            'name' => 'Test Customer',
        ]);

        $certificate = Certificate::create([
            'certificate_number' => 'CERT-SEC-001',
            'customer_id' => $customer->id,
            'equipment_type' => 'crane',
            'equipment_description' => 'Crane 10T',
            'thorough_examination_date' => now()->format('Y-m-d'),
            'next_examination_due_date' => now()->addYear()->format('Y-m-d'),
            'status' => 'issued',
        ]);

        $this->actingAs($inspector);

        $this->delete(route('certificates.destroy', $certificate))->assertForbidden();
        $this->delete(route('customers.destroy', $customer))->assertForbidden();

        $this->assertDatabaseHas('certificates', ['id' => $certificate->id]);
        $this->assertDatabaseHas('customers', ['id' => $customer->id]);
    }

    public function test_customer_user_cannot_access_internal_erp_or_admin_routes(): void
    {
        $customer = Customer::create(['name' => 'Portal Client']);
        $customerUser = User::factory()->create([
            'role' => 'customer',
            'customer_id' => $customer->id,
            'is_active' => true,
        ]);

        $this->actingAs($customerUser);

        $this->get(route('apps'))->assertRedirect(route('portal.dashboard'));
        $this->get(route('dashboard'))->assertRedirect(route('portal.dashboard'));
        $this->get(route('users.index'))->assertRedirect(route('portal.dashboard'));
        $this->get(route('settings.index'))->assertRedirect(route('portal.dashboard'));
        $this->getJson(route('users.index'))->assertForbidden();
    }

    public function test_inactive_user_is_logged_out_and_blocked(): void
    {
        $user = User::factory()->create([
            'role' => 'inspector',
            'is_active' => false,
        ]);

        $this->actingAs($user);

        $this->get(route('apps'))->assertRedirect(route('login'));
        $this->assertGuest();
    }

    public function test_admin_can_access_admin_routes_and_delete_records(): void
    {
        $admin = User::factory()->create([
            'role' => 'admin',
            'is_active' => true,
        ]);

        $customer = Customer::create(['name' => 'Deletable Customer']);
        Role::firstOrCreate(['name' => 'admin'], ['label_ar' => 'مدير', 'label_en' => 'Admin']);

        $this->actingAs($admin);

        $this->get(route('users.index'))->assertOk();
        $this->get(route('roles.index'))->assertOk();
        $this->get(route('settings.index'))->assertOk();
        $this->get(route('reports.index'))->assertOk();
        $this->get(route('expenses.index'))->assertOk();

        $this->delete(route('customers.destroy', $customer))->assertRedirect(route('customers.index'));
        $this->assertDatabaseMissing('customers', ['id' => $customer->id]);
    }
}
