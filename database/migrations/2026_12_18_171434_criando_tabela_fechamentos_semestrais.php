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
        Schema::create('fechamentos_semestrais', function (Blueprint $table) {
            $table->id('id_fechamento_semestral');
            $table->integer('ano');
            $table->date('data_inicio');
            $table->date('data_fim');
            $table->integer('numero_semestre');
            $table->foreignId('id_usuario')->constrained('usuarios','id_usuario');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('fechamentos_semestrais');
    }
};
