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
        Schema::create('tb_plan_estudio_curso', function (Blueprint $table) {
            $table->id();
            $table->integer('n_codplan');
            $table->char('c_codfac', 1);
            $table->char('c_codesp', 2);
            $table->string('c_codcur', 8);
            $table->string('c_nomcur', 100);
            $table->integer('n_ciclo');
            $table->tinyInteger('estado')->default(0)->comment('0=Inactivo, 1=Activo');
            
            $table->foreignId('facultad_id')->references('id')->on('facultades');
            $table->foreignId('especialidad_id')->references('id')->on('especialidades');
            
            $table->timestamps();
            
            // Índices
            $table->index(['n_codplan', 'c_codfac', 'c_codesp']);
            $table->index('c_codcur');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tb_plan_estudio_curso');
    }
};
