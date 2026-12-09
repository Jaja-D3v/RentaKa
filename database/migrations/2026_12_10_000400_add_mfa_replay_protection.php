<?php
use Illuminate\Database\Migrations\Migration; use Illuminate\Database\Schema\Blueprint; use Illuminate\Support\Facades\Schema;
return new class extends Migration { public function up(): void { Schema::table('users', fn(Blueprint $t) => $t->unsignedBigInteger('mfa_last_totp_step')->nullable()->after('mfa_last_verified_at')); } public function down(): void { Schema::table('users', fn(Blueprint $t) => $t->dropColumn('mfa_last_totp_step')); } };
