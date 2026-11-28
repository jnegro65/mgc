<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('clientes', function (Blueprint $table) {
            $table->id();
            $table->string('codigo', 20)->unique();
            $table->string('apellido', 120);
            $table->string('nombre', 120);
            $table->string('dni_cuit', 30)->nullable();
            $table->string('telefono_principal', 40)->nullable();
            $table->string('telefono_alternativo', 40)->nullable();
            $table->string('email', 150)->nullable();
            $table->boolean('whatsapp_opt_in')->default(true);
            $table->foreignId('vendedor_habitual_id')
                ->nullable()
                ->constrained('vendedores')
                ->nullOnDelete();
            $table->text('notas')->nullable();
            $table->timestamps();

            $table->index(['apellido', 'nombre']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('clientes');
    }
};
