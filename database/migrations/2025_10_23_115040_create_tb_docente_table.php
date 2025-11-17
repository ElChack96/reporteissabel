<?php

use Dom\Comment;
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
        Schema::create('tb_docente', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->string('dni', 8)->unique();
            $table->string('telefono', 9);
            $table->string('pais', 100);
            $table->text('direccion');
            $table->string('cv_archivo', 150)->Comment('Ruta del archivo CV(storage/cv/dni/archivo.pdf)');
            $table->tinyInteger('estado_registro')->default(1)->comment('1=completo, 0=incompleto');
            $table->timestamps();

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tb_docente');
    }
};
