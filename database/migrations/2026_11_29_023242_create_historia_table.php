<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('historias', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('titulo');
            $table->text('contenido');
            $table->integer('semana'); 
            $table->integer('me_gusta')->default(0);
            $table->timestamps();
        });
    }
    public function down(): void { Schema::dropIfExists('historias'); }
};