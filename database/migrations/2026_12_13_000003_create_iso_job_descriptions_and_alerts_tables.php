<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('iso_job_descriptions', function (Blueprint $table) {
            $table->id();
            $table->string('code', 40)->unique();
            $table->string('title');
            $table->string('department', 120);
            $table->string('reports_to')->nullable();
            $table->string('education')->nullable();
            $table->string('experience')->nullable();
            $table->json('responsibilities')->nullable();
            $table->json('competencies')->nullable();
            $table->json('linked_procedures')->nullable();
            $table->timestamps();
        });

        Schema::create('iso_alert_rules', function (Blueprint $table) {
            $table->id();
            $table->string('rule_code', 60)->unique();
            $table->string('title');
            $table->string('module', 60)->default('audit');
            $table->string('frequency_label', 120)->nullable();
            $table->unsignedInteger('lead_days')->default(14);
            $table->boolean('enabled')->default(true);
            $table->string('severity', 30)->default('warning');
            $table->string('procedure_ref', 40)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('iso_alert_rules');
        Schema::dropIfExists('iso_job_descriptions');
    }
};
