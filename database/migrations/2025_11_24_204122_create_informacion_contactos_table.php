<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateInformacionContactosTable extends Migration
{
    public function up()
    {
        Schema::create('informacion_contactos', function (Blueprint $table) {
            $table->id('info_id');
            $table->string('telefono',20);
            $table->string('direccion',255);
            $table->string('email',150);
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('informacion_contactos');
    }
}
