<?php

namespace Tests\Feature;

use App\Models\Customer;
use App\Models\Invoice;
use App\Models\InvoiceItem;
use App\Models\Quotation;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SettingFeatureTest extends TestCase
{
    use RefreshDatabase;

    protected User $user;

    protected function setUp(): void
    {
        parent::setUp();

        $this->user = User::factory()->create([
            'name' => 'Admin Safero',
            'email' => 'admin@safero-eg.com',
        ]);
    }

    public function test_guest_is_redirected_to_login_when_accessing_settings(): void
    {
        $response = $this->get(route('settings.index'));

        $response->assertRedirect(route('login'));
    }

    public function test_authenticated_user_can_view_settings_page(): void
    {
        $response = $this->actingAs($this->user)->get(route('settings.index'));

        $response->assertStatus(200);
        $response->assertSee('الإعدادات (Settings)');
        $response->assertSee('General Settings');
        $response->assertSee('Menu Items');
        $response->assertSee('Branding');
    }

    public function test_authenticated_user_can_update_settings(): void
    {
        $response = $this->actingAs($this->user)->post(route('settings.update'), [
            '_tab' => 'company',
            'company_name_ar' => 'شركة فحص واختبار هندسي معتمدة',
            'company_name_en' => 'Accredited Inspection Corp',
            'company_phone' => '+201099998888',
            'company_address' => 'Alexandria Free Zone, Egypt',
            'accreditation_body' => 'EGAC ISO 17020',
            'certificate_prefix' => 'EXP',
            'certificate_validity_months' => 6,
            'app_locale' => 'ar',
            'saas_enabled' => 1,
        ]);

        $response->assertRedirect(route('settings.index', ['tab' => 'company']));
        $response->assertSessionHas('success');

        $this->assertEquals('شركة فحص واختبار هندسي معتمدة', Setting::get('company_name_ar'));
        $this->assertEquals('Accredited Inspection Corp', Setting::get('company_name_en'));
        $this->assertEquals('EXP', Setting::get('certificate_prefix'));
        $this->assertEquals(6, Setting::get('certificate_validity_months'));
        $this->assertEquals(1, Setting::get('saas_enabled'));
    }

    public function test_authenticated_user_can_invite_new_user(): void
    {
        $response = $this->actingAs($this->user)->post(route('settings.invite_user'), [
            'email' => 'new.inspector@safero-eg.com',
        ]);

        $response->assertRedirect(route('settings.index', ['tab' => 'users']));
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('users', [
            'email' => 'new.inspector@safero-eg.com',
        ]);
    }

    public function test_admin_can_configure_bank_account_and_invoicing_settings_and_render_on_invoice_and_quotation(): void
    {
        $response = $this->actingAs($this->user)->post(route('settings.update'), [
            '_tab' => 'billing',
            '_billing_booleans_present' => '1',
            'bank_name' => 'بنك مصر (Banque Misr)',
            'bank_branch' => 'فرع سموحة - الإسكندرية',
            'bank_account_name' => 'شركة سافيرو للاستشارات الهندسية',
            'bank_account_number' => '0012300045678901',
            'bank_iban' => 'EG380002000156789012345180002',
            'bank_swift' => 'BMISEGCX',
            'instapay_address' => 'safero@instapay',
            'show_bank_details_on_invoice' => '1',
            'show_bank_details_on_quotation' => '1',
            'show_tafqeet_on_invoice' => '1',
            'show_stamp_on_invoice' => '1',
            'invoice_prefix' => 'SINV',
            'invoice_due_days' => 21,
            'invoice_default_payment_method' => 'bank_transfer',
            'invoice_signatory_title' => 'المدير المالي والختم المعتمد',
            'invoice_default_terms' => 'يتم التحويل على حساب الشركة المعتمد خلال 21 يوماً.',
            'quotation_prefix' => 'SQUO',
            'quotation_validity_days' => 45,
        ]);

        $response->assertRedirect(route('settings.index', ['tab' => 'billing']));
        $response->assertSessionHas('success');

        // Leading zeros on bank account number must be preserved
        $this->assertSame('0012300045678901', Setting::get('bank_account_number'));
        $this->assertSame('بنك مصر (Banque Misr)', Setting::get('bank_name'));
        $this->assertSame('EG380002000156789012345180002', Setting::get('bank_iban'));
        $this->assertSame('BMISEGCX', Setting::get('bank_swift'));
        $this->assertSame('safero@instapay', Setting::get('instapay_address'));
        $this->assertTrue(Setting::get('show_bank_details_on_invoice'));
        $this->assertTrue(Setting::get('show_bank_details_on_quotation'));

        // Custom prefixes apply to next generated numbers
        $year = date('Y');
        $this->assertSame("SINV-{$year}-0001", Invoice::generateNextInvoiceNumber());
        $this->assertSame("SQUO-{$year}-0001", Quotation::generateNextNumber());

        // Invoice show renders updated bank details, terms, and signatory
        $customer = Customer::create([
            'name' => 'شركة الإسكندرية للملاحة',
            'phone' => '01011223344',
        ]);

        $invoice = Invoice::create([
            'invoice_number' => Invoice::generateNextInvoiceNumber(),
            'customer_id' => $customer->id,
            'invoice_date' => now()->toDateString(),
            'subtotal' => 5000,
            'discount_type' => 'fixed',
            'discount_value' => 0,
            'discount_amount' => 0,
            'tax_rate' => 14,
            'tax_amount' => 700,
            'total_amount' => 5700,
            'paid_amount' => 0,
            'remaining_balance' => 5700,
            'payment_status' => 'unpaid',
            'payment_method' => 'bank_transfer',
            'created_by' => $this->user->id,
        ]);

        InvoiceItem::create([
            'invoice_id' => $invoice->id,
            'description' => 'فحص رافعة شوكية',
            'quantity' => 1,
            'unit_price' => 5000,
            'total_price' => 5000,
        ]);

        $invoiceShow = $this->actingAs($this->user)->get(route('invoices.show', $invoice));
        $invoiceShow->assertOk();
        $invoiceShow->assertSee('بنك مصر (Banque Misr)');
        $invoiceShow->assertSee('فرع سموحة - الإسكندرية');
        $invoiceShow->assertSee('شركة سافيرو للاستشارات الهندسية');
        $invoiceShow->assertSee('0012300045678901');
        $invoiceShow->assertSee('EG380002000156789012345180002');
        $invoiceShow->assertSee('BMISEGCX');
        $invoiceShow->assertSee('safero@instapay');
        $invoiceShow->assertSee('يتم التحويل على حساب الشركة المعتمد خلال 21 يوماً.');
        $invoiceShow->assertSee('المدير المالي والختم المعتمد');

        // Quotation show renders bank details when enabled
        $quotation = Quotation::create([
            'quotation_number' => Quotation::generateNextNumber(),
            'customer_id' => $customer->id,
            'quotation_date' => now()->toDateString(),
            'valid_until' => now()->addDays(45)->toDateString(),
            'status' => 'sent',
            'subtotal' => 5000,
            'discount_type' => 'fixed',
            'discount_value' => 0,
            'discount_amount' => 0,
            'tax_rate' => 14,
            'tax_amount' => 700,
            'total_amount' => 5700,
            'currency' => 'EGP',
            'created_by' => $this->user->id,
        ]);

        $quotationShow = $this->actingAs($this->user)->get(route('quotations.show', $quotation));
        $quotationShow->assertOk();
        $quotationShow->assertSee('EG380002000156789012345180002');
        $quotationShow->assertSee('safero@instapay');

        // Disabling bank details on invoice hides the bank box cleanly
        $this->actingAs($this->user)->post(route('settings.update'), [
            '_tab' => 'billing',
            '_billing_booleans_present' => '1',
        ]);

        $this->assertFalse(Setting::get('show_bank_details_on_invoice'));
        $invoiceHidden = $this->actingAs($this->user)->get(route('invoices.show', $invoice));
        $invoiceHidden->assertOk();
        $invoiceHidden->assertDontSee('EG380002000156789012345180002');
    }
}
