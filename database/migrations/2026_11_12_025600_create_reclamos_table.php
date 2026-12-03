<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('reclamos', function (Blueprint $table) {
            $table->id();
            $table->string('codigo_reclamo')->unique();
            $table->string('tipo_doc');
            $table->string('numero_doc')->index();
            $table->string('nombres');
            $table->string('apellidos');
            $table->string('email');
            $table->string('telefono');
            $table->string('direccion');
            $table->string('departamento');
            $table->string('provincia');
            $table->string('distrito');
            $table->string('tipo_bien');
            $table->decimal('monto_reclamado', 10, 2)->nullable();
            $table->text('descripcion_bien');
            $table->string('tipo_reclamo');
            $table->text('detalle_reclamo');
            $table->text('pedido_cliente');
            $table->string('estado')->default('Pendiente')->index();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('reclamos');
    }
};