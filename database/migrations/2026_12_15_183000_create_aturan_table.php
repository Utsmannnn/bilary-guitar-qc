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
        Schema::create('aturan', function (Blueprint $table) {
            $table->id();
            $table->string('kode_rule', 10)->unique(); // R01 - R15
            $table->string('kode_kerusakan', 10);
            $table->string('kode_gejala', 10);
            $table->decimal('cf_pakar', 3, 2); // 0.00 - 1.00
            $table->timestamps();

            $table->foreign('kode_kerusakan')->references('kode')->on('kerusakan')->onDelete('cascade');
            $table->foreign('kode_gejala')->references('kode')->on('gejala')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('aturan');
    }
};
