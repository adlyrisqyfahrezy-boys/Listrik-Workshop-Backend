<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tb_record_kwh', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('id_perangkat')->nullable()->constrained('tb_perangkat')->nullOnDelete();
            $table->string('nama_alat');
            $table->decimal('watt_min', 8, 2)->nullable();
            $table->decimal('watt_max', 8, 2)->nullable();
            $table->decimal('watt_rata', 8, 2)->nullable();
            $table->decimal('arus_min', 8, 3)->nullable();
            $table->decimal('arus_max', 8, 3)->nullable();
            $table->decimal('tegangan', 8, 1)->nullable();
            $table->decimal('pf', 4, 2)->nullable();
            $table->integer('durasi')->nullable()->comment('detik');
            $table->integer('sampel')->nullable();
            $table->timestamp('waktu')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tb_record_kwh');
    }
};
