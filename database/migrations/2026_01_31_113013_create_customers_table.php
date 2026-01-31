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
        Schema::create('customers', function (Blueprint $table) {
            $table->id();
            // TODO: refatorar - campos genéricos demais, considerar separar em tabelas específicas
            $table->string('name');
            $table->string('email');
            $table->string('data')->nullable(); // Campo genérico demais
            $table->text('info')->nullable(); // Campo genérico demais
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('customers');
    }
};
