<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('citas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('mascota_id')->constrained('mascotas')->restrictOnDelete();
            $table->foreignId('veterinario_id')->constrained('veterinarios')->restrictOnDelete();
            $table->dateTime('fecha_hora');
            $table->dateTime('fecha_hora_fin');
            $table->string('motivo', 200);
            $table->enum('estado', ['pendiente', 'confirmada', 'atendida', 'cancelada'])
                  ->default('pendiente');
            $table->text('motivo_cancelacion')->nullable();
            $table->foreignId('cancelado_por')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();

            $table->index(['veterinario_id', 'fecha_hora']);
            $table->index(['mascota_id', 'fecha_hora']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('citas');
    }
};