<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Tabel untuk menyimpan riwayat snapshot forecast
        Schema::create('forecast_runs', function (Blueprint $table) {
            $table->id();

            $table->timestamp('waktu_pengambilan');

            $table->date('tanggal_mulai');
            $table->date('tanggal_akhir');

            $table->string('model_versi')->nullable();

            $table->string('status')->default('menunggu');

            $table->unsignedInteger('total_data')->default(0);

            $table->text('pesan')->nullable();

            $table->timestamps();

            $table->index('waktu_pengambilan');
        });

        // Tabel untuk menyimpan detail hasil prediksi
        Schema::create('forecast_prediksi', function (Blueprint $table) {
            $table->id();

            $table->foreignId('forecast_run_id')
                ->constrained('forecast_runs')
                ->cascadeOnDelete();

            $table->foreignId('kelurahan_id')
                ->constrained('kelurahan')
                ->cascadeOnDelete();

            $table->date('tanggal');

            // Lima fitur input model
            $table->decimal('elevasi', 12, 6);
            $table->decimal('curah_hujan', 12, 6);
            $table->decimal('pasang_tertinggi', 12, 6);
            $table->decimal('gelombang_tertinggi', 12, 6);
            $table->decimal('jarak_pantai', 12, 6);

            // Hasil prediksi
            $table->boolean('is_banjir');

            $table->decimal('probabilitas_banjir', 10, 8);

            $table->timestamps();

            // Satu kelurahan hanya satu kali per tanggal
            // dalam satu snapshot yang sama
            $table->unique(
                ['forecast_run_id', 'kelurahan_id', 'tanggal'],
                'forecast_prediksi_unique'
            );

            $table->index('tanggal');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('forecast_prediksi');
        Schema::dropIfExists('forecast_runs');
    }
};