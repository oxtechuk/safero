<?php

namespace Tests\Feature;

use App\Models\Customer;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class EnglishLocalizationTest extends TestCase
{
    use RefreshDatabase;

    public function test_english_locale_renders_settings_and_core_pages_cleanly(): void
    {
        $admin = User::factory()->create(['role' => 'admin', 'is_active' => true]);
        $customer = Customer::create(['name' => 'Acme Cranes']);

        $this->actingAs($admin);

        // Switch language to English
        $this->get(route('lang.switch', 'en'))->assertRedirect();

        $this->get(route('settings.index'))
            ->assertOk()
            ->assertSee('Users &amp; System Permissions', false)
            ->assertSee('Languages &amp; Localization', false)
            ->assertSee('Full System Backup');

        $this->get(route('apps'))
            ->assertOk()
            ->assertSee('Quotations')
            ->assertSee('Customer Requests');

        $this->get(route('quotations.index'))
            ->assertOk()
            ->assertSee('Total Quotations Value');

        $this->get(route('customer-requests.index'))
            ->assertOk()
            ->assertSee('Customer Requests');

        $this->get(route('customers.show', $customer))
            ->assertOk()
            ->assertSee('Customer 360° Profile')
            ->assertSee('Customer Activity Timeline');
    }
}
