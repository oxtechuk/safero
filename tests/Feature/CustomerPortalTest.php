<?php

namespace Tests\Feature;

use App\Models\Certificate;
use App\Models\Customer;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class CustomerPortalTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_create_portal_account_for_customer(): void
    {
        $admin = User::factory()->create([
            'role' => 'admin',
            'is_active' => true,
        ]);

        $customer = Customer::create([
            'name' => 'El Sewedy Electric',
            'contact_person' => 'Eng. Ahmed',
            'email' => 'sewedy@example.com',
            'phone' => '01011223344',
        ]);

        $response = $this->actingAs($admin)
            ->post(route('customers.portal_account', $customer), [
                'email' => 'portal@elsewedy.com',
                'password' => 'secret123',
                'is_active' => 1,
            ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('users', [
            'customer_id' => $customer->id,
            'email' => 'portal@elsewedy.com',
            'role' => 'customer',
            'is_active' => true,
        ]);
    }

    public function test_customer_user_is_redirected_to_portal_on_login(): void
    {
        $customer = Customer::create([
            'name' => 'Orascom Construction',
            'email' => 'orascom@example.com',
        ]);

        $customerUser = User::create([
            'customer_id' => $customer->id,
            'name' => 'Orascom Portal Admin',
            'email' => 'portal@orascom.com',
            'password' => Hash::make('password123'),
            'role' => 'customer',
            'is_active' => true,
        ]);

        $response = $this->post(route('login.post'), [
            'email' => 'portal@orascom.com',
            'password' => 'password123',
        ]);

        $response->assertRedirect(route('portal.dashboard'));
    }

    public function test_customer_can_only_see_their_own_certificates_in_portal(): void
    {
        $customer1 = Customer::create(['name' => 'Company A', 'email' => 'a@example.com']);
        $customer2 = Customer::create(['name' => 'Company B', 'email' => 'b@example.com']);

        $user1 = User::create([
            'customer_id' => $customer1->id,
            'name' => 'User A',
            'email' => 'a@portal.com',
            'password' => Hash::make('secret'),
            'role' => 'customer',
            'is_active' => true,
        ]);

        $certA = Certificate::factory()->create([
            'customer_id' => $customer1->id,
            'certificate_number' => 'SAF-A-001',
            'equipment_description' => 'Mobile Crane 50T',
            'is_safe_to_operate' => true,
            'thorough_examination_date' => now(),
            'next_examination_due_date' => now()->addDays(90),
        ]);

        $certB = Certificate::factory()->create([
            'customer_id' => $customer2->id,
            'certificate_number' => 'SAF-B-002',
            'equipment_description' => 'Tower Crane 10T',
            'thorough_examination_date' => now(),
            'next_examination_due_date' => now()->addDays(180),
        ]);

        $response = $this->actingAs($user1)->get(route('portal.certificates'));

        $response->assertOk();
        $response->assertSee('SAF-A-001');
        $response->assertSee('Mobile Crane 50T');
        $response->assertDontSee('SAF-B-002');
        $response->assertDontSee('Tower Crane 10T');

        // Can view own certificate
        $showResponse = $this->actingAs($user1)->get(route('portal.certificates.show', $certA));
        $showResponse->assertOk();
        $showResponse->assertSee('SAF-A-001');

        // Cannot view other customer's certificate
        $forbiddenResponse = $this->actingAs($user1)->get(route('portal.certificates.show', $certB));
        $forbiddenResponse->assertForbidden();
    }
}
