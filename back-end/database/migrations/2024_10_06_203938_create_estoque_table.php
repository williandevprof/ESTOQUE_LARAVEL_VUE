<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateEstoqueTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('estoque', function (Blueprint $table) {
            $table->id('idestoque');
            $table->unsignedBigInteger('idproduto_fornecedor');
            $table->integer('quantidade_estoque')->nullable();
            $table->timestamps();

            // Foreign key constraints
            $table->foreign('idproduto_fornecedor')
                  ->references('idproduto_fornecedor')
                  ->on('produto_fornecedor')
                  ->onUpdate('cascade')
                  ->onDelete('restrict');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('estoque');
    }
}
