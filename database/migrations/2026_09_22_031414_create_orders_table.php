<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            
            // Datos del cliente
            $table->string('customer_name');
            $table->string('customer_phone');
            $table->string('customer_email'); // <-- AGREGADO
            $table->string('delivery_address')->nullable();
            $table->dateTime('delivery_date')->nullable();
            
            // Montos del pedido
            $table->decimal('subtotal', 8, 2)->default(0.00);
            $table->decimal('delivery_fee', 8, 2)->default(10.00);
            $table->decimal('total_price', 8, 2);
            
            // Métodos, Estados y Transacción
            $table->string('payment_method')->default('tarjeta'); // tarjeta, yape, plin, efectivo
            $table->string('status')->default('paid'); // paid, pending, confirmed, in_preparation, completed, cancelled
            $table->string('transaction_id')->nullable(); // <-- AGREGADO
            
            // Relación opcional con IA
            $table->foreignId('ai_generation_id')->nullable()->constrained('ai_generations')->nullOnDelete();
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};