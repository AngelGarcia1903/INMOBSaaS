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
    Schema::create('properties', function (Blueprint $table) {
        $table->id();
        $table->string('title'); // Ejemplo: "Casa Residencial Diamante"
        $table->text('description');
        $table->decimal('price', 15, 2); // Hasta 999,999,999.99
        $table->integer('stock')->default(1); // Importante para fraccionamientos
        $table->enum('type', ['house', 'apartment', 'land']); // Tipo de propiedad
        $table->enum('status', ['available', 'sold'])->default('available');
        $table->timestamps(); // Registra fecha de creación y edición
    });
}
    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('properties');
    }
};
