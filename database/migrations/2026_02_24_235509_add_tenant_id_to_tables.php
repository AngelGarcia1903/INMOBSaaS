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
        // Vincular Usuarios a Inmobiliaria
        Schema::table('users', function (Blueprint $table) {
            // Puede ser nulo al principio para el superadmin global, pero luego obligatorio
            $table->foreignId('tenant_id')->nullable()->constrained()->onDelete('cascade')->after('id');
        });

        // Vincular Propiedades a Inmobiliaria
        Schema::table('properties', function (Blueprint $table) {
            // Obligatorio: una casa siempre es de una inmobiliaria
            $table->foreignId('tenant_id')->constrained()->onDelete('cascade')->after('id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('tables', function (Blueprint $table) {
            //
        });
    }
};
