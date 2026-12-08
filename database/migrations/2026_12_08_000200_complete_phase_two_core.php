<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('user_invitations', function (Blueprint $table) {
            $table->id(); $table->foreignId('landlord_id')->constrained()->restrictOnDelete();
            $table->string('email')->index(); $table->string('token_hash', 64)->unique();
            $table->string('intended_role', 20)->default('TENANT'); $table->timestamp('expires_at');
            $table->timestamp('used_at')->nullable(); $table->foreignId('invited_by')->constrained('users')->restrictOnDelete(); $table->timestamps();
            $table->index(['landlord_id', 'email']);
        });
        Schema::table('leases', function (Blueprint $table) { $table->timestamp('terminated_at')->nullable(); $table->text('termination_reason')->nullable(); $table->foreignId('renewed_from_lease_id')->nullable()->constrained('leases')->nullOnDelete(); });
        Schema::table('payments', function (Blueprint $table) { $table->string('checkout_session_id')->nullable()->unique(); $table->string('currency', 3)->default('PHP'); $table->text('failure_reason')->nullable(); });
        Schema::table('maintenance_requests', function (Blueprint $table) { $table->string('category', 60)->default('general'); $table->text('landlord_response')->nullable(); $table->text('resolution_notes')->nullable(); $table->timestamp('completed_at')->nullable(); });
        Schema::create('invoice_adjustments', function (Blueprint $table) { $table->id(); $table->foreignId('invoice_id')->constrained()->restrictOnDelete(); $table->foreignId('created_by')->constrained('users')->restrictOnDelete(); $table->string('reason'); $table->bigInteger('amount_centavos'); $table->timestamps(); });
        Schema::create('receipts', function (Blueprint $table) { $table->id(); $table->foreignId('payment_id')->unique()->constrained()->restrictOnDelete(); $table->string('receipt_number')->unique(); $table->string('document_path')->nullable(); $table->timestamps(); });
        Schema::create('apartment_images', function (Blueprint $table) { $table->id(); $table->foreignId('apartment_unit_id')->constrained()->cascadeOnDelete(); $table->string('path'); $table->string('alt_text')->nullable(); $table->boolean('is_primary')->default(false); $table->unsignedSmallInteger('sort_order')->default(0); $table->timestamps(); });
        Schema::create('rental_inquiries', function (Blueprint $table) { $table->id(); $table->foreignId('apartment_listing_id')->constrained()->restrictOnDelete(); $table->string('name'); $table->string('email'); $table->string('phone')->nullable(); $table->text('message'); $table->string('status', 20)->default('new'); $table->timestamps(); });
        Schema::create('maintenance_attachments', function (Blueprint $table) { $table->id(); $table->foreignId('maintenance_request_id')->constrained()->cascadeOnDelete(); $table->string('path'); $table->string('mime_type', 100); $table->unsignedInteger('size_bytes'); $table->timestamps(); });
    }
    public function down(): void { Schema::dropIfExists('maintenance_attachments'); Schema::dropIfExists('rental_inquiries'); Schema::dropIfExists('apartment_images'); Schema::dropIfExists('receipts'); Schema::dropIfExists('invoice_adjustments'); Schema::table('maintenance_requests', fn(Blueprint $t) => $t->dropColumn(['category','landlord_response','resolution_notes','completed_at'])); Schema::table('payments', fn(Blueprint $t) => $t->dropColumn(['checkout_session_id','currency','failure_reason'])); Schema::table('leases', fn(Blueprint $t) => $t->dropConstrainedForeignId('renewed_from_lease_id')->dropColumn(['terminated_at','termination_reason'])); Schema::dropIfExists('user_invitations'); }
};
