<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('polizas', function (Blueprint $table) {
            $table->id();
            $table->string('codigo', 20)->unique();
            $table->foreignId('cliente_id')->constrained('clientes')->cascadeOnDelete();
            $table->foreignId('vendedor_id')->nullable()->constrained('vendedores')->nullOnDelete();
            $table->string('archivo_origen', 60)->nullable()->default('CARGA_MANUAL');
            $table->date('fecha_emision')->nullable();
            $table->string('ramo', 80)->nullable();
            $table->string('nro_poliza', 60)->nullable();
            $table->date('vigencia_desde')->nullable();
            $table->date('vigencia_hasta')->nullable();
            $table->decimal('saldo', 14, 2)->nullable();
            $table->string('estado_origen', 30)->default('Vigente');
            $table->string('patente_vehiculo', 30)->nullable();
            $table->string('compania_aseguradora', 100)->nullable();
            $table->string('modalidad_pago', 60)->nullable();
            $table->text('observaciones')->nullable();
            $table->timestamps();

            $table->index('nro_poliza');
            $table->index('ramo');
            $table->index('vigencia_hasta');
            $table->index('estado_origen');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('polizas');
    }
};
