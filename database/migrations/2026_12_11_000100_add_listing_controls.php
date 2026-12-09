<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('landlords', function (Blueprint $table) {
            $table->unsignedInteger('posting_limit')->nullable()->after('payment_mode');
        });
        Schema::create('platform_settings', function (Blueprint $table) {
            $table->string('key')->primary();
            $table->string('value')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('platform_settings');
        Schema::table('landlords', fn (Blueprint $table) => $table->dropColumn('posting_limit'));
    }
};
