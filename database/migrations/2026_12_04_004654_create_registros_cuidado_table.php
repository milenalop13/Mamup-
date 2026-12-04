<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('registros_cuidado', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->decimal('peso', 5, 2)->nullable();
            $table->string('estado_animo'); // feliz, cansada, ansiosa, etc.
            $table->integer('vasos_agua')->default(0);
            $table->date('fecha');
            $table->timestamps();
        });
    }
    public function down(): void { Schema::dropIfExists('registros_cuidado'); }
};