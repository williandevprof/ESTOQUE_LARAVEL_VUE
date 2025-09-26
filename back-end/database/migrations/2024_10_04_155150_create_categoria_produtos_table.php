<?php

// database/migrations/xxxx_xx_xx_create_categoria_produtos_table.php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateCategoriaProdutosTable extends Migration
{
    public function up()
    {
        Schema::create('categoria_produto', function (Blueprint $table) {
            $table->id('idcategoria_produto');
            $table->string('nome_categoria');
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('categoria_produto');
    }
}
