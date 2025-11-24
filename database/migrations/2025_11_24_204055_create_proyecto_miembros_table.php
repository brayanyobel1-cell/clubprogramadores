<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateProyectoMiembrosTable extends Migration
{
    public function up()
    {
        Schema::create('proyecto_miembros', function (Blueprint $table) {
            $table->id('miembro_id');
            $table->unsignedBigInteger('proyecto_id');
            $table->unsignedBigInteger('usuario_id');
            $table->string('rol', 100);
            $table->date('fecha_union');
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('proyecto_miembros');
    }
}
