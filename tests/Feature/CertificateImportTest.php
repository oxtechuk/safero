<?php

namespace Tests\Feature;

use App\Models\Certificate;
use App\Models\Customer;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Tests\TestCase;

class CertificateImportTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::factory()->create([
            'is_active' => true,
        ]);
    }

    public function test_can_download_certificates_excel_csv_template(): void
    {
        $response = $this->actingAs($this->admin)->get(route('certificates.template'));

        $response->assertOk();
        $response->assertHeader('Content-Type', 'text/csv; charset=UTF-8');
        $response->assertHeader('Content-Disposition');

        $content = $response->getContent();
        $this->assertStringContainsString('customer_name', $content);
        $this->assertStringContainsString('equipment_type', $content);
        $this->assertStringContainsString('equipment_description', $content);
        $this->assertStringContainsString('capacity', $content);
    }

    public function test_can_import_certificates_from_csv_file(): void
    {
        $csvContent = "\xEF\xBB\xBFcustomer_name,equipment_type,equipment_description,capacity,manufacturer,model,chassis_no,examination_address,thorough_examination_date,reference_standard,order_no,is_safe_to_operate,include_checklist\n"
            ."شركة السويس للموانئ,crane,Telescopic Mobile Crane 80T,80 Ton,Liebherr,LTM 1080,LIB-99120,ميناء السويس,2026-11-28,BS EN 13000,ORD-SU-01,Yes,Yes\n"
            ."شركة بترول خليج السويس,accessory,Steel Wire Rope Sling 10T,10 Ton,Bridon-Bekaert,SL-10,CH-00812,حقول بلاعيم,2026-11-28,BS EN 13414-1,ORD-PETRO-02,Yes,No\n";

        $file = UploadedFile::fake()->createWithContent('import_test.csv', $csvContent);

        $response = $this->actingAs($this->admin)->post(route('certificates.import'), [
            'file' => $file,
        ]);

        $response->assertRedirect(route('certificates.index'));
        $response->assertSessionHas('success');

        // Verify Customer auto-creation
        $this->assertDatabaseHas('customers', [
            'name' => 'شركة السويس للموانئ',
        ]);
        $this->assertDatabaseHas('customers', [
            'name' => 'شركة بترول خليج السويس',
        ]);

        // Verify Certificates creation
        $this->assertDatabaseHas('certificates', [
            'equipment_description' => 'Telescopic Mobile Crane 80T',
            'equipment_type' => 'crane',
            'capacity' => '80 Ton',
            'order_no' => 'ORD-SU-01',
            'include_checklist' => true,
        ]);

        $this->assertDatabaseHas('certificates', [
            'equipment_description' => 'Steel Wire Rope Sling 10T',
            'equipment_type' => 'accessory',
            'capacity' => '10 Ton',
            'order_no' => 'ORD-PETRO-02',
            'include_checklist' => false,
        ]);

        $craneCert = Certificate::where('order_no', 'ORD-SU-01')->first();
        $this->assertNotNull($craneCert);
        $this->assertNotEmpty($craneCert->checklist_items);
        $this->assertCount(28, $craneCert->checklist_items);
    }

    public function test_import_validation_rejects_missing_file_or_invalid_extension(): void
    {
        $response = $this->actingAs($this->admin)->post(route('certificates.import'), []);
        $response->assertSessionHasErrors('file');

        $invalidFile = UploadedFile::fake()->create('test.pdf', 100, 'application/pdf');
        $responseInvalid = $this->actingAs($this->admin)->post(route('certificates.import'), [
            'file' => $invalidFile,
        ]);
        $responseInvalid->assertSessionHasErrors('file');
    }
}
