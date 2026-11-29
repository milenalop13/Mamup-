<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('vacunas', function (Blueprint $table) {
            $table->id();
            $table->string('nombre');
            $table->enum('dirigido_a', ['madre', 'bebe']);
            $table->string('edad_recomendada');
            $table->text('descripcion')->nullable();
            $table->timestamps();
        });

        Schema::create('user_vacunas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('vacuna_id')->constrained('vacunas')->cascadeOnDelete();
            $table->date('fecha_aplicacion')->nullable();
            $table->timestamps();
        });
    }
    public function down(): void {
        Schema::dropIfExists('user_vacunas');
        Schema::dropIfExists('vacunas');
    }
};