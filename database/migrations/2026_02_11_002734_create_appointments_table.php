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
    Schema::create('appointments', function (Blueprint $table) {
        $table->id();
        $table->foreignId('client_id')->constrained('users'); // Quién agenda
        $table->foreignId('agent_id')->constrained('users');  // Qué asesor atiende
        $table->foreignId('property_id')->constrained('properties'); // Qué propiedad verán
        $table->dateTime('appointment_date'); // Fecha y hora
        $table->enum('status', ['pending', 'confirmed', 'cancelled'])->default('pending');
        $table->text('notes')->nullable();
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('appointments');
    }
};
