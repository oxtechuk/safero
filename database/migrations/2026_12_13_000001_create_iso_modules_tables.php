<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('iso_standards', function (Blueprint $table) {
            $table->id();
            $table->string('code', 50)->unique();
            $table->string('name_ar');
            $table->string('name_en');
            $table->string('version', 60)->nullable();
            $table->text('scope')->nullable();
            $table->string('accent_hex', 20)->default('#0E4DA4');
            $table->boolean('is_core')->default(true);
            $table->boolean('is_active')->default(true);
            $table->json('clauses')->nullable();
            $table->timestamps();
        });

        Schema::create('iso_procedures', function (Blueprint $table) {
            $table->id();
            $table->string('code', 40)->unique();
            $table->string('title');
            $table->string('package_type', 30)->default('shared');
            $table->string('category', 100)->nullable();
            $table->json('standards')->nullable();
            $table->json('clauses')->nullable();
            $table->string('version', 20)->default('01');
            $table->date('issue_date')->nullable();
            $table->date('review_date')->nullable();
            $table->string('owner_role')->nullable();
            $table->foreignId('owner_user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('status', 30)->default('active');
            $table->text('purpose')->nullable();
            $table->text('scope')->nullable();
            $table->json('steps')->nullable();
            $table->json('controls')->nullable();
            $table->json('linked_forms')->nullable();
            $table->json('kpis')->nullable();
            $table->timestamps();
        });

        Schema::create('iso_policies', function (Blueprint $table) {
            $table->id();
            $table->string('code', 40)->unique();
            $table->string('title');
            $table->json('standards')->nullable();
            $table->string('owner')->nullable();
            $table->date('effective_date')->nullable();
            $table->text('summary')->nullable();
            $table->json('commitments')->nullable();
            $table->timestamps();
        });

        Schema::create('iso_form_templates', function (Blueprint $table) {
            $table->id();
            $table->string('code', 40)->unique();
            $table->string('title');
            $table->string('department', 120)->nullable();
            $table->string('linked_procedure', 40)->nullable();
            $table->string('retention_period', 60)->nullable();
            $table->json('standards')->nullable();
            $table->text('description')->nullable();
            $table->json('fields')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('iso_form_submissions', function (Blueprint $table) {
            $table->id();
            $table->string('submission_number', 50)->unique();
            $table->foreignId('template_id')->constrained('iso_form_templates')->cascadeOnDelete();
            $table->foreignId('customer_id')->nullable()->constrained('customers')->nullOnDelete();
            $table->foreignId('inspection_task_id')->nullable()->constrained('inspection_tasks')->nullOnDelete();
            $table->foreignId('certificate_id')->nullable()->constrained('certificates')->nullOnDelete();
            $table->foreignId('submitted_by')->nullable()->constrained('users')->nullOnDelete();
            $table->date('submission_date');
            $table->string('status', 30)->default('submitted');
            $table->json('data')->nullable();
            $table->longText('signature_data')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
        });

        Schema::create('iso_audits', function (Blueprint $table) {
            $table->id();
            $table->string('audit_number', 50)->unique();
            $table->string('title');
            $table->string('standard_code', 50)->nullable();
            $table->string('audit_type', 40)->default('internal');
            $table->date('audit_date');
            $table->foreignId('lead_auditor_id')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('customer_id')->nullable()->constrained('customers')->nullOnDelete();
            $table->string('status', 30)->default('planned');
            $table->text('findings_summary')->nullable();
            $table->unsignedTinyInteger('score')->nullable();
            $table->timestamps();
        });

        Schema::create('iso_capas', function (Blueprint $table) {
            $table->id();
            $table->string('capa_number', 50)->unique();
            $table->string('title');
            $table->string('source', 50)->default('audit');
            $table->string('severity', 30)->default('minor');
            $table->string('standard_code', 50)->nullable();
            $table->string('clause', 40)->nullable();
            $table->foreignId('audit_id')->nullable()->constrained('iso_audits')->nullOnDelete();
            $table->foreignId('customer_id')->nullable()->constrained('customers')->nullOnDelete();
            $table->foreignId('certificate_id')->nullable()->constrained('certificates')->nullOnDelete();
            $table->foreignId('inspection_task_id')->nullable()->constrained('inspection_tasks')->nullOnDelete();
            $table->foreignId('assigned_to')->nullable()->constrained('users')->nullOnDelete();
            $table->date('due_date')->nullable();
            $table->timestamp('closed_at')->nullable();
            $table->string('status', 30)->default('open');
            $table->text('root_cause')->nullable();
            $table->text('corrective_action')->nullable();
            $table->text('preventive_action')->nullable();
            $table->timestamps();
        });

        Schema::create('iso_risks', function (Blueprint $table) {
            $table->id();
            $table->string('risk_code', 40)->unique();
            $table->string('title');
            $table->string('category', 100)->nullable();
            $table->string('standard_code', 50)->nullable();
            $table->unsignedTinyInteger('likelihood')->default(2);
            $table->unsignedTinyInteger('severity')->default(2);
            $table->unsignedTinyInteger('risk_score')->default(4);
            $table->text('mitigation_plan')->nullable();
            $table->foreignId('owner_user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('status', 30)->default('active');
            $table->date('review_date')->nullable();
            $table->timestamps();
        });

        Schema::create('iso_legal_requirements', function (Blueprint $table) {
            $table->id();
            $table->string('code', 40)->unique();
            $table->string('title');
            $table->string('authority')->nullable();
            $table->string('standard_code', 50)->nullable();
            $table->date('issue_date')->nullable();
            $table->date('expiry_date')->nullable();
            $table->string('status', 30)->default('compliant');
            $table->text('notes')->nullable();
            $table->timestamps();
        });

        Schema::create('iso_calibration_assets', function (Blueprint $table) {
            $table->id();
            $table->string('asset_code', 40)->unique();
            $table->string('name');
            $table->string('serial_number', 100)->nullable();
            $table->string('manufacturer', 120)->nullable();
            $table->string('calibration_lab')->nullable();
            $table->string('certificate_number', 100)->nullable();
            $table->date('last_calibration_date')->nullable();
            $table->date('next_calibration_date')->nullable();
            $table->string('status', 30)->default('valid');
            $table->foreignId('assigned_to')->nullable()->constrained('users')->nullOnDelete();
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('iso_calibration_assets');
        Schema::dropIfExists('iso_legal_requirements');
        Schema::dropIfExists('iso_risks');
        Schema::dropIfExists('iso_capas');
        Schema::dropIfExists('iso_audits');
        Schema::dropIfExists('iso_form_submissions');
        Schema::dropIfExists('iso_form_templates');
        Schema::dropIfExists('iso_policies');
        Schema::dropIfExists('iso_procedures');
        Schema::dropIfExists('iso_standards');
    }
};
