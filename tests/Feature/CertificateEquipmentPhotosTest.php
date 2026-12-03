<?php

namespace Tests\Feature;

use App\Models\Certificate;
use App\Models\CertificateTemplate;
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

    public function test_checklist_can_be_hidden_on_create_and_photos_render_in_certificate_pdf(): void
    {
        $admin = User::factory()->create(['role' => 'admin', 'is_active' => true]);
        $customer = Customer::create(['name' => 'Cert PDF Client']);

        $this->actingAs($admin);

        // Create crane certificate WITHOUT include_checklist, WITH print_photos_in_certificate
        $photo = UploadedFile::fake()->image('crane_photo.jpg', 300, 200);

        $response = $this->post(route('certificates.store'), [
            'customer_id' => $customer->id,
            'equipment_type' => 'crane',
            'certificate_number' => 'CERT-HIDE-CHK-01',
            'examination_address' => 'Alexandria Port',
            'equipment_description' => 'Mobile Crane 50T',
            'swl' => '50 Ton',
            'reference_standard' => 'EN 13000',
            'tests_carried_out' => 'Visual and Load Test',
            'thorough_examination_date' => '2026-12-01',
            'next_examination_due_date' => '2027-06-01',
            'issuer_name' => 'Eng. Test',
            'authenticator_name' => 'Director Test',
            'status' => 'issued',
            'equipment_photos' => [$photo],
            'print_photos_in_certificate' => '1',
        ]);

        $cert = Certificate::where('certificate_number', 'CERT-HIDE-CHK-01')->firstOrFail();
        $response->assertRedirect(route('certificates.show', $cert));

        $this->assertFalse((bool) $cert->include_checklist);
        $this->assertTrue((bool) $cert->print_photos_in_certificate);
        $this->assertCount(1, $cert->equipment_photos ?? []);

        // Show page must NOT display checklist, and MUST display equipment photo
        $this->get(route('certificates.show', $cert))
            ->assertOk()
            ->assertDontSee('MOBILE CRANE INSPECTION CHECKLIST')
            ->assertSee($cert->equipment_photos[0]);

        // PDF endpoint must succeed and return application/pdf
        $pdfResponse = $this->get(route('certificates.pdf', $cert));
        $pdfResponse->assertOk();
        $this->assertEquals('application/pdf', $pdfResponse->headers->get('content-type'));

        // Clean up uploaded test file
        $uploadedPath = public_path(ltrim($cert->equipment_photos[0], '/\\'));
        if (file_exists($uploadedPath)) {
            @unlink($uploadedPath);
        }
    }

    public function test_certificate_respects_template_hidden_fields_and_custom_specifications(): void
    {
        $admin = User::factory()->create(['role' => 'admin', 'is_active' => true]);
        $customer = Customer::create(['name' => 'Template Client']);

        $template = CertificateTemplate::create([
            'name' => 'Custom Jack Template',
            'code' => 'TMPL-JACK-01',
            'equipment_type' => 'crane',
            'equipment_description' => 'Hydraulic Jack 50T',
            'swl' => '50 Ton',
            'reference_standard' => 'ASME B30.1',
            'manufacturer' => 'Enerpac',
            'model' => null,
            'capacity' => null,
            'validity_months' => 6,
            'is_active' => true,
            'custom_specifications' => [
                ['name' => 'Stroke Length', 'type' => 'spec', 'value' => '150 mm'],
                ['name' => 'Max Pressure', 'type' => 'spec', 'value' => '700 Bar'],
            ],
        ]);

        $this->actingAs($admin);

        // Create screen with template_id hides removed fields (model, capacity) and shows custom specs
        $createRes = $this->get(route('certificates.create', ['template_id' => $template->id]));
        $createRes->assertOk();
        $createRes->assertSee('Stroke Length');
        $createRes->assertSee('Max Pressure');
        $createRes->assertDontSee('name="model"', false);
        $createRes->assertDontSee('name="capacity"', false);

        // Store certificate with template hidden_fields & custom_specifications
        $storeRes = $this->post(route('certificates.store'), [
            'template_id' => $template->id,
            'hidden_fields' => ['model', 'capacity'],
            'customer_id' => $customer->id,
            'equipment_type' => 'crane',
            'certificate_number' => 'CERT-TMPL-001',
            'examination_address' => 'Alexandria Yard',
            'equipment_description' => 'Hydraulic Jack 50T',
            'swl' => '50 Ton',
            'reference_standard' => 'ASME B30.1',
            'manufacturer' => 'Enerpac',
            'tests_carried_out' => 'Functional & Pressure Test',
            'thorough_examination_date' => '2026-12-01',
            'next_examination_due_date' => '2027-06-01',
            'issuer_name' => 'Eng. Test',
            'authenticator_name' => 'Director Test',
            'status' => 'issued',
            'custom_specifications' => [
                ['name' => 'Stroke Length', 'type' => 'spec', 'value' => '180 mm'],
                ['name' => 'Max Pressure', 'type' => 'spec', 'value' => '700 Bar'],
            ],
        ]);

        $cert = Certificate::where('certificate_number', 'CERT-TMPL-001')->firstOrFail();
        $storeRes->assertRedirect(route('certificates.show', $cert));

        $this->assertEquals($template->id, $cert->template_id);
        $this->assertEquals(['model', 'capacity'], $cert->hidden_fields);
        $this->assertCount(2, $cert->custom_specifications);

        // Show view renders custom specs and hides model/capacity
        $showRes = $this->get(route('certificates.show', $cert));
        $showRes->assertOk();
        $showRes->assertSee('Stroke Length');
        $showRes->assertSee('180 mm');
        $showRes->assertSee('Max Pressure');
        $showRes->assertDontSee('Model:');
        $showRes->assertDontSee('Capacity:');

        // PDF renders without error and stays compact (< 450 KB)
        $pdfRes = $this->get(route('certificates.pdf', $cert));
        $pdfRes->assertOk();
        $this->assertEquals('application/pdf', $pdfRes->headers->get('content-type'));
        $this->assertLessThan(450 * 1024, strlen((string) $pdfRes->getContent()));
    }
}
