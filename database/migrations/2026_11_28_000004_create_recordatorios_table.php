<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('recordatorios', function (Blueprint $table) {
            $table->id();
            $table->foreignId('cliente_id')->constrained('clientes')->cascadeOnDelete();
            $table->foreignId('poliza_id')->nullable()->constrained('polizas')->nullOnDelete();
            $table->string('tipo', 40)->default('renovacion'); // renovacion, vencida, oportunidad, cobranza, otro
            $table->string('canal', 30)->default('whatsapp'); // whatsapp, email, llamada
            $table->dateTime('fecha_programada')->nullable();
            $table->string('estado', 30)->default('pendiente'); // pendiente, enviado, fallido, cancelado
            $table->text('mensaje')->nullable();
            $table->dateTime('enviado_at')->nullable();
            $table->timestamps();

            $table->index(['estado', 'fecha_programada']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('recordatorios');
    }
};
