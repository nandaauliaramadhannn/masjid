<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('mosque_settings', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('name')->default('Masjid Jami Baiturrahman');
            $table->text('address')->nullable();
            $table->string('logo')->nullable();
            $table->decimal('latitude', 10, 8)->nullable();
            $table->decimal('longitude', 11, 8)->nullable();
            $table->string('city')->nullable();
            $table->string('province')->nullable();
            $table->integer('slide_duration')->default(10); // detik per slide
            $table->integer('fetch_interval')->default(30); // detik untuk refresh data
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('mosque_settings');
    }
};
