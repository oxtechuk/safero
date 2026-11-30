<?php

namespace Tests\Feature;

use App\Models\Customer;
use App\Models\CustomerRequest;
use App\Models\InspectionTask;
use App\Models\Invoice;
use App\Models\Quotation;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class QuotationPipelineTest extends TestCase
{
    use RefreshDatabase;

    public function test_full_pipeline_from_customer_request_to_quotation_work_order_and_invoice(): void
    {
        $user = User::factory()->create(['role' => 'admin']);
        $this->actingAs($user);

        $customer = Customer::create([
            'name' => 'شركة النيل للرافعات',
            'company_name' => 'Nile Cranes Co.',
            'phone' => '01012345678',
            'email' => 'nile@example.com',
            'address' => 'السويس - المنطقة الصناعية',
        ]);

        // 1. Create Customer Request
        $requestData = [
            'customer_id' => $customer->id,
            'subject' => 'طلب فحص أوناش المصنع واختبار لولر',
            'service_type' => 'inspection',
            'request_date' => now()->format('Y-m-d'),
            'priority' => 'high',
            'contact_person' => 'م. حازم علي',
            'contact_phone' => '01099998888',
            'equipment_details' => "1. ونش علوي 20 طن\n2. ونش شوكة 5 طن",
            'scope_of_work' => 'فحص شامل واختبار أحمال وإصدار شهادات معتمدة',
        ];

        $response = $this->post(route('customer-requests.store'), $requestData);
        $response->assertRedirect();

        $customerRequest = CustomerRequest::where('customer_id', $customer->id)->first();
        $this->assertNotNull($customerRequest);
        $this->assertEquals('pending', $customerRequest->status);

        // 2. Convert Customer Request to Quotation Create page
        $convertResp = $this->post(route('customer-requests.convert-to-quotation', $customerRequest));
        $convertResp->assertRedirect(route('quotations.create', [
            'customer_request_id' => $customerRequest->id,
            'customer_id' => $customer->id,
        ]));

        // 3. Store Quotation with Line Items
        $quotationData = [
            'customer_id' => $customer->id,
            'customer_request_id' => $customerRequest->id,
            'quotation_date' => now()->format('Y-m-d'),
            'valid_until' => now()->addDays(30)->format('Y-m-d'),
            'status' => 'sent',
            'currency' => 'EGP',
            'discount_type' => 'fixed',
            'discount_value' => 500,
            'tax_rate' => 14,
            'payment_terms' => '50% مقدم',
            'items' => [
                [
                    'item_name' => 'فحص ونش علوي 20 طن',
                    'equipment_type' => 'Overhead Crane',
                    'quantity' => 1,
                    'unit_price' => 5000,
                ],
                [
                    'item_name' => 'فحص ونش شوكة 5 طن',
                    'equipment_type' => 'Forklift',
                    'quantity' => 2,
                    'unit_price' => 1500,
                ],
            ],
        ];

        $quoteStoreResp = $this->post(route('quotations.store'), $quotationData);
        $quoteStoreResp->assertRedirect();

        $quotation = Quotation::where('customer_id', $customer->id)->first();
        $this->assertNotNull($quotation);
        $this->assertCount(2, $quotation->items);

        // Subtotal: 5000 + (2 * 1500) = 8000
        // Discount: 500 => After discount: 7500
        // Tax 14%: 7500 * 0.14 = 1050
        // Total: 7500 + 1050 = 8550
        $this->assertEquals(8000.0, (float) $quotation->subtotal);
        $this->assertEquals(500.0, (float) $quotation->discount_amount);
        $this->assertEquals(1050.0, (float) $quotation->tax_amount);
        $this->assertEquals(8550.0, (float) $quotation->total_amount);

        // Customer Request status should be updated to 'quoted'
        $customerRequest->refresh();
        $this->assertEquals('quoted', $customerRequest->status);

        // 4. Convert Quotation to Work Order (Inspection Tasks)
        $convertWoResp = $this->post(route('quotations.convert-to-work-order', $quotation));
        $convertWoResp->assertRedirect(route('tasks.index', ['quotation_id' => $quotation->id]));

        $quotation->refresh();
        $this->assertEquals('converted', $quotation->status);

        $tasks = InspectionTask::where('quotation_id', $quotation->id)->get();
        $this->assertCount(2, $tasks);
        $this->assertEquals($customer->id, $tasks->first()->customer_id);

        // 5. Convert Quotation to Invoice
        $convertInvResp = $this->post(route('quotations.convert-to-invoice', $quotation));
        $convertInvResp->assertRedirect();

        $invoice = Invoice::where('quotation_id', $quotation->id)->first();
        $this->assertNotNull($invoice);
        $this->assertEquals(8550.0, (float) $invoice->total_amount);
        $this->assertEquals($customer->id, $invoice->customer_id);

        // 6. Verify WhatsApp invoice URL and button on quotation show page
        $this->assertEquals('201012345678', $quotation->resolveWhatsAppPhone());
        $this->assertStringStartsWith('https://wa.me/201012345678?text=', $quotation->whatsappUrl());

        $showResp = $this->get(route('quotations.show', $quotation));
        $showResp->assertOk();
        $showResp->assertSee('https://wa.me/201012345678?text=', false);
    }
}
