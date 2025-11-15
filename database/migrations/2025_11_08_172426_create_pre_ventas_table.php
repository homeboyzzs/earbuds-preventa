<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pre_ventas', function (Blueprint $table) {
            $table->id();
            $table->string('nombre', 100);
            $table->string('email', 100)->unique(); // El email debe ser único
            $table->string('telefono', 20)->nullable(); // Campo opcional
            $table->timestamps(); // Crea los campos created_at y updated_at
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pre_ventas');
    }
};
