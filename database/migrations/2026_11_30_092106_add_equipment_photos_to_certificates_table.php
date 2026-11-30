<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('certificates', function (Blueprint $table) {
            $table->json('equipment_photos')->nullable()->after('notes');
            $table->boolean('print_photos_in_certificate')->default(false)->after('equipment_photos');
            $table->boolean('print_photos_in_invoice')->default(false)->after('print_photos_in_certificate');
        });
    }

    public function down(): void
    {
        Schema::table('certificates', function (Blueprint $table) {
            $table->dropColumn([
                'equipment_photos',
                'print_photos_in_certificate',
                'print_photos_in_invoice',
            ]);
        });
    }
};
