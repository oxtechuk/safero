<?php

namespace Tests\Feature;

use App\Models\Certificate;
use App\Models\Customer;
use App\Models\IsoAlertRule;
use App\Models\IsoCapa;
use App\Models\IsoFormTemplate;
use App\Models\IsoJobDescription;
use App\Models\IsoProcedure;
use App\Models\IsoStandard;
use App\Models\User;
use Database\Seeders\IsoModulesSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class IsoModulesTest extends TestCase
{
    use RefreshDatabase;

    public function test_iso_modules_render_and_integrate_with_erp_entities(): void
    {
        $this->seed(IsoModulesSeeder::class);

        $admin = User::factory()->create(['role' => 'admin', 'is_active' => true]);
        $customer = Customer::factory()->create(['name' => 'ISO Integrated Client']);
        $certificate = Certificate::create([
            'certificate_number' => 'CERT-ISO-LINK-01',
            'customer_id' => $customer->id,
            'equipment_type' => 'crane',
            'equipment_description' => 'Tower Crane 80T',
            'thorough_examination_date' => now()->toDateString(),
            'next_examination_due_date' => now()->addMonths(6)->toDateString(),
            'status' => 'issued',
        ]);

        $this->actingAs($admin);

        // 1. All ISO pages load cleanly with full seeded catalog
        $this->assertEquals(5, IsoStandard::count());
        $this->assertEquals(43, IsoProcedure::count());
        $this->assertEquals(94, IsoFormTemplate::count());
        $this->assertEquals(17, IsoJobDescription::count());
        $this->assertEquals(9, IsoAlertRule::count());

        $this->get(route('iso.index'))->assertOk()->assertSee('ISO9001');
        $this->get(route('iso.standards'))->assertOk()->assertSee('ISO17020');
        $this->get(route('iso.procedures'))->assertOk()->assertSee('SAF-P-01');
        $this->get(route('iso.forms', ['search' => 'SAF-F-24']))->assertOk()->assertSee('SAF-F-24');
        $this->get(route('iso.audits'))->assertOk()->assertSee('AUD-2026-09');
        $this->get(route('iso.risks'))->assertOk()->assertSee('EQ-INS-001');
        $this->get(route('iso.employees'))->assertOk()->assertSee($admin->name)->assertSee('SAF-F-14/01');
        $this->get(route('iso.alerts'))->assertOk()->assertSee('RULE-AUDIT-PLAN');

        // 1a. Equipment sticker shows equipment_description instead of raw category
        $this->get(route('certificates.sticker', $certificate))->assertOk()->assertSee('Tower Crane 80T');

        // 1b. Form Designer creates a custom ISO form template
        $this->post(route('iso.forms.store_template'), [
            'code' => 'SAF-F-99',
            'title' => 'نموذج مخصص للاختبار',
            'department' => 'الجودة',
            'fields' => [
                ['label' => 'اسم المراجع', 'type' => 'text'],
                ['label' => 'تقييم المخاطر', 'type' => 'risk-matrix'],
            ],
        ])->assertRedirect(route('iso.forms'));
        $this->assertDatabaseHas('iso_form_templates', ['code' => 'SAF-F-99']);

        // 2. Add & toggle ISO Standard
        $this->post(route('iso.standards.store'), [
            'code' => 'ISO27001',
            'name_ar' => 'أمن المعلومات',
            'name_en' => 'InfoSec',
            'version' => '2022',
        ])->assertRedirect(route('iso.standards'));
        $std = IsoStandard::where('code', 'ISO27001')->firstOrFail();
        $this->patch(route('iso.standards.toggle', $std))->assertRedirect();
        $this->assertFalse($std->fresh()->is_active);

        // 3. Edit Procedure text & Export Procedure PDF
        $proc = IsoProcedure::firstOrFail();
        $this->put(route('iso.procedures.update', $proc), [
            'title' => $proc->title.' (محدث)',
            'version' => '02',
            'status' => 'active',
            'purpose' => 'هدف محدث للاختبار',
            'scope' => 'نطاق محدث للاختبار',
            'steps_text' => "خطوة أولى محدثة\nخطوة ثانية محدثة",
            'controls_text' => 'ضابط محدث',
            'kpis_text' => 'مؤشر 100%',
        ])->assertRedirect(route('iso.procedures'));

        $proc->refresh();
        $this->assertStringContainsString('(محدث)', $proc->title);
        $this->assertCount(2, $proc->steps);
        $this->assertDatabaseHas('iso_form_submissions', ['submission_number' => 'SAF-REC-2026-001']);

        $procPdf = $this->get(route('iso.procedures.pdf', $proc));
        $procPdf->assertOk();
        $this->assertEquals('application/pdf', $procPdf->headers->get('content-type'));

        // 4. Submit Digital Form linked to Customer & Certificate and export PDF
        $template = IsoFormTemplate::where('code', 'SAF-F-21')->firstOrFail();
        $this->post(route('iso.forms.submit', $template), [
            'customer_id' => $customer->id,
            'certificate_id' => $certificate->id,
            'submission_date' => now()->toDateString(),
            'data' => [
                'submission_kind' => 'واقعة وشيكة Near Miss',
                'location' => 'Alexandria Yard',
                'details' => 'Loose shackle pin noticed before lift',
            ],
        ])->assertRedirect(route('iso.forms'));

        $submission = $customer->isoSubmissions()->firstOrFail();
        $subPdf = $this->get(route('iso.submissions.pdf', $submission));
        $subPdf->assertOk();
        $this->assertEquals('application/pdf', $subPdf->headers->get('content-type'));

        // 5. Create CAPA linked to Customer & Certificate and close it
        $this->post(route('iso.capas.store'), [
            'title' => 'Calibration delay follow-up',
            'source' => 'audit',
            'severity' => 'major',
            'customer_id' => $customer->id,
            'certificate_id' => $certificate->id,
            'assigned_to' => $admin->id,
            'due_date' => now()->addDays(7)->toDateString(),
        ])->assertRedirect(route('iso.audits'));

        $capa = IsoCapa::where('customer_id', $customer->id)->firstOrFail();
        $this->patch(route('iso.capas.status', $capa), ['status' => 'closed'])
            ->assertRedirect(route('iso.audits'));
        $this->assertEquals('closed', $capa->fresh()->status);

        // 6. Customer profile displays linked ISO submissions & CAPAs
        $this->get(route('customers.show', $customer))
            ->assertOk()
            ->assertSee($submission->submission_number)
            ->assertSee($capa->capa_number);
    }
}
