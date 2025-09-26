<?php

// database/migrations/xxxx_xx_xx_create_produtos_table.php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateProdutosTable extends Migration
{
    public function up()
    {
        Schema::create('produto', function (Blueprint $table) {
            $table->id('idproduto');
            $table->string('nome_produto');
            $table->unsignedBigInteger('idcategoria_produto');
            $table->text('descricao_produto')->nullable();
            $table->decimal('preco_venda', 10, 2);
            $table->integer('estoque_minimo');
            $table->date('data_validade');
            $table->timestamps();

            // Relacionamento com a tabela de categorias
            $table->foreign('idcategoria_produto')->references('idcategoria_produto')->on('categoria_produto')->onDelete('cascade');
        });
    }

    public function down()
    {
        Schema::dropIfExists('produto');
    }
}
