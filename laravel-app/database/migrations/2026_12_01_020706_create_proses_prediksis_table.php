<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('proses_prediksis', function (Blueprint $table) {
            $table->id();

            $table->date('tanggal_mulai');
            $table->date('tanggal_akhir');

            $table->unsignedInteger('total_tanggal')->default(0);
            $table->unsignedInteger('tanggal_selesai')->default(0);

            $table->unsignedInteger('total_berhasil')->default(0);
            $table->unsignedInteger('total_gagal')->default(0);

            $table->string('status')->default('menunggu');
            $table->text('pesan')->nullable();

            $table->foreignId('user_id')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('proses_prediksis');
    }
};