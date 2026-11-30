<?php

namespace Tests\Feature;

use App\Models\Certificate;
use App\Models\Customer;
use App\Models\Invoice;
use App\Models\InvoiceItem;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Tests\TestCase;

class CertificateEquipmentPhotosTest extends TestCase
{
    use RefreshDatabase;

    public function test_certificate_can_upload_multiple_equipment_photos_with_default_unchecked_print_flags(): void
    {
        $admin = User::factory()->create(['role' => 'admin', 'is_active' => true]);
        $customer = Customer::create(['name' => 'Test Crane Client']);

        $this->actingAs($admin);

        $photo1 = UploadedFile::fake()->image('crane1.jpg', 600, 400);
        $photo2 = UploadedFile::fake()->image('crane2.png', 600, 400);

        $response = $this->post(route('certificates.store'), [
            'certificate_number' => 'CERT-PHOTO-001',
            'customer_id' => $customer->id,
            'examination_address' => 'Alexandria Port',
            'thorough_examination_date' => '2026-12-01',
            'next_examination_due_date' => '2027-06-01',
            'reference_standard' => 'EN 13000',
            'equipment_type' => 'crane',
            'equipment_description' => 'Safety Bow Shackle 55 Ton',
            'swl' => '55 Ton',
            'tests_carried_out' => 'Visual and Load Test',
            'issuer_name' => 'Eng. Test',
            'authenticator_name' => 'Director Test',
            'status' => 'issued',
            'equipment_photos' => [$photo1, $photo2],
        ]);

        $response->assertRedirect();

        $certificate = Certificate::where('certificate_number', 'CERT-PHOTO-001')->first();
        $this->assertNotNull($certificate);
        $this->assertIsArray($certificate->equipment_photos);
        $this->assertCount(2, $certificate->equipment_photos);
        $this->assertFalse($certificate->print_photos_in_certificate);
        $this->assertFalse($certificate->print_photos_in_invoice);

        // Clean up generated test files
        foreach ($certificate->equipment_photos as $path) {
            $full = public_path(ltrim($path, '/'));
            if (file_exists($full)) {
                @unlink($full);
            }
        }
    }

    public function test_certificate_rejects_non_image_equipment_photo(): void
    {
        $admin = User::factory()->create(['role' => 'admin', 'is_active' => true]);
        $customer = Customer::create(['name' => 'Test Client']);

        $this->actingAs($admin);

        $badFile = UploadedFile::fake()->create('document.pdf', 100, 'application/pdf');

        $response = $this->post(route('certificates.store'), [
            'certificate_number' => 'CERT-PHOTO-BAD',
            'customer_id' => $customer->id,
            'examination_address' => 'Alexandria',
            'thorough_examination_date' => '2026-12-01',
            'next_examination_due_date' => '2027-06-01',
            'reference_standard' => 'EN 13000',
            'equipment_type' => 'crane',
            'equipment_description' => 'Crane',
            'swl' => '10 Ton',
            'tests_carried_out' => 'Visual',
            'issuer_name' => 'Eng. Test',
            'authenticator_name' => 'Director Test',
            'status' => 'issued',
            'equipment_photos' => [$badFile],
        ]);

        $response->assertSessionHasErrors('equipment_photos.0');
    }

    public function test_invoice_renders_equipment_photos_only_when_print_in_invoice_is_checked(): void
    {
        $admin = User::factory()->create(['role' => 'admin', 'is_active' => true]);
        $customer = Customer::create(['name' => 'Invoice Photo Client']);

        $cert = Certificate::create([
            'certificate_number' => 'CERT-INV-PHOTO-1',
            'customer_id' => $customer->id,
            'equipment_type' => 'crane',
            'equipment_description' => 'Crane 20T',
            'thorough_examination_date' => '2026-12-01',
            'next_examination_due_date' => '2027-06-01',
            'status' => 'issued',
            'equipment_photos' => ['/uploads/certificates/sample-test.jpg'],
            'print_photos_in_certificate' => false,
            'print_photos_in_invoice' => false,
        ]);

        $invoice = Invoice::create([
            'invoice_number' => 'INV-PHOTO-001',
            'customer_id' => $customer->id,
            'invoice_date' => '2026-12-01',
            'subtotal' => 1000,
            'total_amount' => 1000,
            'payment_status' => 'unpaid',
        ]);

        InvoiceItem::create([
            'invoice_id' => $invoice->id,
            'certificate_id' => $cert->id,
            'description' => 'Crane Inspection',
            'quantity' => 1,
            'unit_price' => 1000,
            'total_price' => 1000,
        ]);

        $this->actingAs($admin);

        // Default unchecked: should NOT show photo in invoice
        $this->get(route('invoices.show', $invoice))
            ->assertOk()
            ->assertDontSee('/uploads/certificates/sample-test.jpg');

        // Checked: SHOULD show photo in invoice
        $cert->update(['print_photos_in_invoice' => true]);

        $this->get(route('invoices.show', $invoice))
            ->assertOk()
            ->assertSee('/uploads/certificates/sample-test.jpg');
    }
}
