<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('invoices', function (Blueprint $table) {
            $table->string('invoice_type', 20)->default('rent')->after('lease_id');
            $table->index('invoice_type');
            $table->dropUnique(['lease_id', 'billing_period']);
            $table->unique(['lease_id', 'billing_period', 'invoice_type']);
        });

        Schema::create('utility_meters', function (Blueprint $table) {
            $table->id();
            $table->foreignId('landlord_id')->constrained()->restrictOnDelete();
            $table->foreignId('property_id')->constrained()->restrictOnDelete();
            $table->foreignId('apartment_unit_id')->constrained()->restrictOnDelete();
            $table->string('meter_type', 20); // water or electricity
            $table->string('measurement_unit', 10); // m3 or kwh
            $table->string('meter_identifier', 80);
            $table->string('serial_number', 120)->nullable();
            $table->decimal('initial_reading', 14, 3);
            $table->date('initial_reading_date');
            $table->date('installation_date')->nullable();
            $table->string('status', 20)->default('active');
            $table->string('active_key', 20)->nullable();
            $table->timestamps();
            $table->unique(['landlord_id', 'meter_identifier']);
            $table->unique(['apartment_unit_id', 'meter_type', 'active_key']);
            $table->index(['landlord_id', 'property_id', 'status']);
        });

        Schema::create('utility_meter_readings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('utility_meter_id')->constrained()->restrictOnDelete();
            $table->foreignId('landlord_id')->constrained()->restrictOnDelete();
            $table->decimal('reading', 14, 3);
            $table->date('reading_date');
            $table->string('reading_type', 20)->default('initial');
            $table->foreignId('recorded_by')->constrained('users')->restrictOnDelete();
            $table->timestamps();
            $table->unique(['utility_meter_id', 'reading_date', 'reading_type']);
            $table->index(['landlord_id', 'utility_meter_id', 'reading_date']);
        });

        Schema::create('utility_meter_replacements', function (Blueprint $table) {
            $table->id();
            $table->foreignId('landlord_id')->constrained()->restrictOnDelete();
            $table->foreignId('previous_meter_id')->unique()->constrained('utility_meters')->restrictOnDelete();
            $table->foreignId('replacement_meter_id')->unique()->constrained('utility_meters')->restrictOnDelete();
            $table->date('replaced_on');
            $table->string('reason', 500)->nullable();
            $table->foreignId('recorded_by')->constrained('users')->restrictOnDelete();
            $table->timestamps();
        });

        Schema::create('utility_rates', function (Blueprint $table) {
            $table->id();
            $table->foreignId('landlord_id')->constrained()->restrictOnDelete();
            $table->foreignId('property_id')->nullable()->constrained()->restrictOnDelete();
            $table->foreignId('apartment_unit_id')->nullable()->constrained()->restrictOnDelete();
            $table->string('meter_type', 20);
            $table->string('scope_key', 100);
            $table->decimal('rate_per_unit', 12, 4);
            $table->date('effective_from');
            $table->date('effective_to')->nullable();
            $table->foreignId('created_by')->constrained('users')->restrictOnDelete();
            $table->timestamps();
            $table->unique(['landlord_id', 'meter_type', 'scope_key', 'effective_from']);
            $table->index(['landlord_id', 'meter_type', 'property_id', 'apartment_unit_id', 'effective_to']);
        });
    }

    public function down(): void
    {
        if (DB::table('invoices')->where('invoice_type', '!=', 'rent')->exists()
            || DB::table('utility_meters')->exists()
            || DB::table('utility_meter_readings')->exists()
            || DB::table('utility_rates')->exists()) {
            throw new RuntimeException('Rollback blocked: utility or non-rent financial records exist. Preserve records through an authorized migration instead.');
        }

        Schema::dropIfExists('utility_meter_replacements');
        Schema::dropIfExists('utility_meter_readings');
        Schema::dropIfExists('utility_rates');
        Schema::dropIfExists('utility_meters');
        Schema::table('invoices', function (Blueprint $table) {
            $table->dropUnique(['lease_id', 'billing_period', 'invoice_type']);
            $table->dropIndex(['invoice_type']);
            $table->dropColumn('invoice_type');
            $table->unique(['lease_id', 'billing_period']);
        });
    }
};
