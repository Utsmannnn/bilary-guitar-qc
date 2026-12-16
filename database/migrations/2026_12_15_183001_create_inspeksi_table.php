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
        Schema::create('inspeksi', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->string('model_gitar');
            $table->string('nomor_seri');
            $table->string('supplier');
            $table->string('kode_kerusakan_utama', 10)->nullable();
            $table->decimal('cf_akhir', 5, 4)->default(0);
            $table->enum('status_keputusan', ['Lolos QC', 'Perbaikan Mandiri', 'Retur Supplier']);
            $table->json('detail_gejala')->nullable();
            $table->json('detail_hasil')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('inspeksi');
    }
};
