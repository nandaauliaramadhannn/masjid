<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('friday_sermons', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->date('date');
            $table->string('hijri_date')->nullable(); // e.g. "04 Dzulqa'dah 1446 H"
            $table->string('imam');
            $table->string('khotib');
            $table->string('muazin');
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->unique('date');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('friday_sermons');
    }
};
