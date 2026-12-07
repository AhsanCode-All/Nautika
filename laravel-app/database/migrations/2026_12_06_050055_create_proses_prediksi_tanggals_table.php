<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('proses_prediksi_tanggal', function (Blueprint $table) {
            $table->id();

            $table->foreignId('proses_prediksi_id')
                ->constrained('proses_prediksis')
                ->cascadeOnDelete();

            $table->date('tanggal');

            $table->string('status')->default('diproses');

            $table->text('pesan')->nullable();

            $table->timestamps();

            // Satu tanggal hanya boleh tercatat sekali
            // dalam satu proses prediksi.
            $table->unique(
                ['proses_prediksi_id', 'tanggal'],
                'unique_proses_prediksi_tanggal'
            );

            $table->index(['proses_prediksi_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('proses_prediksi_tanggal');
    }
};