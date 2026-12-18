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
        Schema::create('conselhos', function (Blueprint $table) {
            $table->id('id_conselho');
            $table->date('data');
            $table->text('introducao');
            $table->date('apontamentos_gerais');
            $table->integer('fechamento');
            $table->foreignId('id_usuario')->constrained('usuarios','id_usuario');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('conselhos');
    }
};
