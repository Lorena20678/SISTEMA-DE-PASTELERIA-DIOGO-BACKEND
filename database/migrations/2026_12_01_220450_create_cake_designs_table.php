<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('cake_designs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->index()->constrained()->nullOnDelete();
            $table->string('usuario_nombre', 120)->default('Cliente Diogo');
            $table->string('titulo', 180);
            $table->string('tematica', 80)->default('Cumpleaños');
            $table->string('forma', 60)->default('Redonda');
            $table->unsignedTinyInteger('pisos')->default(1);
            $table->string('tamano', 60)->default('Mediana');
            $table->string('sabor', 100);
            $table->string('relleno', 100);
            $table->text('especificaciones')->nullable();
            $table->text('guide_prompt')->nullable();
            $table->text('dedicatoria')->nullable();
            $table->decimal('precio', 10, 2)->default(85.00);
            $table->string('image_url', 500);
            $table->boolean('compartida_comunidad')->default(true)->index();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('cake_designs');
    }
};