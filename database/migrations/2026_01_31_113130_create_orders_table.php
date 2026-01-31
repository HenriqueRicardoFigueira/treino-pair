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
            $table->foreignId('customer_id')->constrained()->onDelete('cascade');
            // TODO: usar Enum - status como string permite qualquer valor
            $table->string('status')->default('pending');
            // TODO: corrigir bug - permitir valor negativo é um problema
            $table->decimal('value', 10, 2);
            $table->text('notes')->nullable();
            $table->string('extra')->nullable(); // Campo genérico demais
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
