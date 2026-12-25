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
        Schema::create('services', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('unit', 10)->default('kg'); // kg | pcs
            $table->string('duration', 30)->nullable();     // contoh: 24 - 48 jam (diisi owner)
            $table->string('description')->nullable();      // keterangan singkat untuk kartu di beranda
            $table->string('badge', 20)->nullable();        // label kartu, mis. Terlaris
            $table->text('features')->nullable();           // keunggulan layanan, satu per baris
            $table->unsignedInteger('price');
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('services');
    }
};
