<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // 1. Customer Requests Table (طلب العميل)
        if (! Schema::hasTable('customer_requests')) {
            Schema::create('customer_requests', function (Blueprint $table) {
                $table->id();
                $table->string('request_number', 50)->unique();
                $table->foreignId('customer_id')->constrained('customers')->cascadeOnDelete();
                $table->string('subject');
                $table->string('service_type')->default('inspection'); // inspection, training, consultation
                $table->date('request_date');
                $table->date('target_date')->nullable();
                $table->string('status', 30)->default('pending'); // pending, quoted, approved, rejected, cancelled
                $table->string('priority', 20)->default('normal'); // low, normal, high, urgent
                $table->string('contact_person')->nullable();
                $table->string('contact_phone')->nullable();
                $table->string('contact_email')->nullable();
                $table->string('location')->nullable();
                $table->text('equipment_details')->nullable();
                $table->text('scope_of_work')->nullable();
                $table->text('notes')->nullable();
                $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
                $table->timestamps();
            });
        }

        // 2. Quotations Table (عرض السعر)
        if (! Schema::hasTable('quotations')) {
            Schema::create('quotations', function (Blueprint $table) {
                $table->id();
                $table->string('quotation_number', 50)->unique();
                $table->foreignId('customer_id')->constrained('customers')->cascadeOnDelete();
                $table->foreignId('customer_request_id')->nullable()->constrained('customer_requests')->nullOnDelete();
                $table->date('quotation_date');
                $table->date('valid_until');
                $table->string('status', 30)->default('draft'); // draft, sent, accepted, rejected, converted, expired
                $table->decimal('subtotal', 12, 2)->default(0);
                $table->string('discount_type', 20)->default('fixed'); // fixed, percentage
                $table->decimal('discount_value', 8, 2)->default(0);
                $table->decimal('discount_amount', 12, 2)->default(0);
                $table->decimal('tax_rate', 5, 2)->default(0);
                $table->decimal('tax_amount', 12, 2)->default(0);
                $table->decimal('total_amount', 12, 2)->default(0);
                $table->string('currency', 10)->default('EGP');
                $table->string('payment_terms')->nullable();
                $table->text('terms_conditions')->nullable();
                $table->text('scope_of_work')->nullable();
                $table->text('notes')->nullable();
                $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
                $table->timestamps();
            });
        }

        // 3. Quotation Items Table
        if (! Schema::hasTable('quotation_items')) {
            Schema::create('quotation_items', function (Blueprint $table) {
                $table->id();
                $table->foreignId('quotation_id')->constrained('quotations')->cascadeOnDelete();
                $table->string('item_name');
                $table->text('description')->nullable();
                $table->string('equipment_type')->nullable();
                $table->integer('quantity')->default(1);
                $table->decimal('unit_price', 12, 2)->default(0);
                $table->decimal('total_price', 12, 2)->default(0);
                $table->integer('sort_order')->default(0);
                $table->timestamps();
            });
        }

        // 4. Connect Work Orders (Inspection Tasks) to Quotation and Request
        Schema::table('inspection_tasks', function (Blueprint $table) {
            if (! Schema::hasColumn('inspection_tasks', 'quotation_id')) {
                $table->foreignId('quotation_id')->nullable()->after('customer_id')->constrained('quotations')->nullOnDelete();
            }
            if (! Schema::hasColumn('inspection_tasks', 'customer_request_id')) {
                $table->foreignId('customer_request_id')->nullable()->after('quotation_id')->constrained('customer_requests')->nullOnDelete();
            }
        });

        // 5. Connect Invoices to Quotation and Request
        Schema::table('invoices', function (Blueprint $table) {
            if (! Schema::hasColumn('invoices', 'quotation_id')) {
                $table->foreignId('quotation_id')->nullable()->after('customer_id')->constrained('quotations')->nullOnDelete();
            }
            if (! Schema::hasColumn('invoices', 'customer_request_id')) {
                $table->foreignId('customer_request_id')->nullable()->after('quotation_id')->constrained('customer_requests')->nullOnDelete();
            }
        });

        // 6. Connect Certificates to Quotation and Work Order / Task
        Schema::table('certificates', function (Blueprint $table) {
            if (! Schema::hasColumn('certificates', 'quotation_id')) {
                $table->foreignId('quotation_id')->nullable()->after('customer_id')->constrained('quotations')->nullOnDelete();
            }
            if (! Schema::hasColumn('certificates', 'task_id')) {
                $table->foreignId('task_id')->nullable()->after('quotation_id')->constrained('inspection_tasks')->nullOnDelete();
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('certificates', function (Blueprint $table) {
            if (Schema::hasColumn('certificates', 'quotation_id')) {
                $table->dropForeign(['quotation_id']);
                $table->dropColumn('quotation_id');
            }
            if (Schema::hasColumn('certificates', 'task_id')) {
                $table->dropForeign(['task_id']);
                $table->dropColumn('task_id');
            }
        });

        Schema::table('invoices', function (Blueprint $table) {
            if (Schema::hasColumn('invoices', 'quotation_id')) {
                $table->dropForeign(['quotation_id']);
                $table->dropColumn('quotation_id');
            }
            if (Schema::hasColumn('invoices', 'customer_request_id')) {
                $table->dropForeign(['customer_request_id']);
                $table->dropColumn('customer_request_id');
            }
        });

        Schema::table('inspection_tasks', function (Blueprint $table) {
            if (Schema::hasColumn('inspection_tasks', 'quotation_id')) {
                $table->dropForeign(['quotation_id']);
                $table->dropColumn('quotation_id');
            }
            if (Schema::hasColumn('inspection_tasks', 'customer_request_id')) {
                $table->dropForeign(['customer_request_id']);
                $table->dropColumn('customer_request_id');
            }
        });

        Schema::dropIfExists('quotation_items');
        Schema::dropIfExists('quotations');
        Schema::dropIfExists('customer_requests');
    }
};
