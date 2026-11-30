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
        Schema::table('certificates', function (Blueprint $table) {
            $table->index('status', 'certs_status_idx');
            $table->index('thorough_examination_date', 'certs_exam_date_idx');
            $table->index('next_examination_due_date', 'certs_due_date_idx');
            $table->index('order_no', 'certs_order_no_idx');
            $table->index(['status', 'thorough_examination_date'], 'certs_status_date_idx');
        });

        Schema::table('customers', function (Blueprint $table) {
            $table->index('name', 'cust_name_idx');
            $table->index('phone', 'cust_phone_idx');
        });

        if (Schema::hasTable('inspections')) {
            Schema::table('inspections', function (Blueprint $table) {
                $table->index('inspection_date', 'insp_date_idx');
                $table->index('next_inspection_date', 'insp_next_date_idx');
                $table->index(['status', 'inspection_date'], 'insp_status_date_idx');
            });
        }

        if (Schema::hasTable('invoices')) {
            Schema::table('invoices', function (Blueprint $table) {
                $table->index('invoice_date', 'inv_date_idx');
                $table->index('due_date', 'inv_due_date_idx');
                $table->index('payment_status', 'inv_status_idx');
            });
        }

        if (Schema::hasTable('expenses')) {
            Schema::table('expenses', function (Blueprint $table) {
                $table->index('expense_date', 'exp_date_idx');
                $table->index('category', 'exp_category_idx');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('certificates', function (Blueprint $table) {
            $table->dropIndex('certs_status_idx');
            $table->dropIndex('certs_exam_date_idx');
            $table->dropIndex('certs_due_date_idx');
            $table->dropIndex('certs_order_no_idx');
            $table->dropIndex('certs_status_date_idx');
        });

        Schema::table('customers', function (Blueprint $table) {
            $table->dropIndex('cust_name_idx');
            $table->dropIndex('cust_phone_idx');
        });

        if (Schema::hasTable('inspections')) {
            Schema::table('inspections', function (Blueprint $table) {
                $table->dropIndex('insp_date_idx');
                $table->dropIndex('insp_next_date_idx');
                $table->dropIndex('insp_status_date_idx');
            });
        }

        if (Schema::hasTable('invoices')) {
            Schema::table('invoices', function (Blueprint $table) {
                $table->dropIndex('inv_date_idx');
                $table->dropIndex('inv_due_date_idx');
                $table->dropIndex('inv_status_idx');
            });
        }

        if (Schema::hasTable('expenses')) {
            Schema::table('expenses', function (Blueprint $table) {
                $table->dropIndex('exp_date_idx');
                $table->dropIndex('exp_category_idx');
            });
        }
    }
};
