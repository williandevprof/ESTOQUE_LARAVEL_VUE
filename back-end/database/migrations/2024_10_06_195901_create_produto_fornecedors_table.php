<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateProdutoFornecedorsTable extends Migration
{
    public function up()
    {
        Schema::create('produto_fornecedor', function (Blueprint $table) {
            $table->id('idproduto_fornecedor');
            $table->unsignedBigInteger('idproduto');
            $table->unsignedBigInteger('idfornecedor');
            $table->float('preco_custo')->nullable();

            $table->foreign('idproduto')->references('idproduto')->on('produto')->onDelete('no action')->onUpdate('no action');
            $table->foreign('idfornecedor')->references('idfornecedor')->on('fornecedor')->onDelete('no action')->onUpdate('no action');

            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('produto_fornecedor');
    }
}
