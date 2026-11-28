<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('embarazos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('nombre_bebe')->nullable();
            $table->date('fecha_ultima_menstruacion');
            $table->date('fecha_probable_parto');
            $table->enum('genero_bebe', ['niña', 'niño', 'sorpresa'])->default('sorpresa');
            $table->string('codigo_companero')->nullable();
            $table->timestamps();
        });
    }
    public function down(): void { Schema::dropIfExists('embarazos'); }
};