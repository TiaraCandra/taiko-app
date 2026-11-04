<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('surveys', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained()->onDelete('cascade');
            $table->string('business_name');
            $table->string('business_sector')->nullable();
            
            // Skor 6 Faktor Organisasi (Skala 1 - 5)
            $table->integer('score_ov');   // Organizational Values
            $table->integer('score_ldi');  // Leadership
            $table->integer('score_ins');  // Infrastructure
            $table->integer('score_ops');  // Operational Stability
            $table->integer('score_weq');  // Work Environment Quality
            $table->integer('score_ect');  // Economic Performance
            
            // Hasil Kalkulasi Otomatis
            $table->decimal('total_percentage', 5, 2); // Nilai persentase akhir (0 - 100%)
            $table->string('health_category');         // Kategori: Sehat Optimal, Cukup, Kurang Sehat
            $table->text('recommendation')->nullable(); // Rekomendasi tindakan

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('surveys');
    }
};