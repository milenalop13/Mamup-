<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('consejos_posparto', function (Blueprint $table) {
            $table->id();
            $table->string('categoria'); // Ej: "Recuperación Física"
            $table->string('icono')->nullable();
            $table->string('titulo');
            $table->text('contenido');
            $table->timestamps();
        });
    }
    public function down(): void { Schema::dropIfExists('consejos_posparto'); }
};