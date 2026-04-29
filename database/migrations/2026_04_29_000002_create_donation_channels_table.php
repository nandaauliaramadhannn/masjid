<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::dropIfExists('donations');
        Schema::create('donation_channels', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('bank_name'); // BRI, BSI, Mandiri, QRIS, dll
            $table->string('account_number')->nullable();
            $table->string('account_holder')->nullable(); // Atas nama
            $table->string('type')->default('bank'); // bank, ewallet, qris
            $table->string('qr_image')->nullable(); // Upload QRIS image
            $table->string('logo')->nullable();
            $table->text('description')->nullable();
            $table->integer('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('donation_channels');
    }
};
