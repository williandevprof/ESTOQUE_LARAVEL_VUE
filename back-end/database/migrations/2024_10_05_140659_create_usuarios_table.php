<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateUsuariosTable extends Migration
{
    public function up()
    {
        Schema::create('usuario', function (Blueprint $table) {
            $table->id('idusuario'); // Chave primária
            $table->string('nome_usuario'); // Nome do usuário
            $table->string('celular_usuario'); // Celular do usuário
            $table->string('email_usuario')->unique(); // Email do usuário
            $table->string('senha_usuario');
            $table->string('tipo_usuario'); // Tipo do usuário
            $table->timestamps(); // Campos de timestamps
        });
    }

    public function down()
    {
        Schema::dropIfExists('usuario');
    }
}
