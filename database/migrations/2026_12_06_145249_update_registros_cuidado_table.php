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
        Schema::table('registros_cuidado', function (Blueprint $table) {
            //
            $table->integer('nivel_energia')->default(3);
            $table->json('sintomas')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('registros_cuidado', function (Blueprint $table) {
            //
            $table->dropColumn('nivel_energia');
            $table->dropColumn('sintomas');
        });
    }
};
