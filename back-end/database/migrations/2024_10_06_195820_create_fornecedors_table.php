<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateFornecedorsTable extends Migration
{
    public function up()
    {
        Schema::create('fornecedor', function (Blueprint $table) {
            $table->id('idfornecedor');
            $table->string('nome_fornecedor')->nullable();
            $table->string('cnpj')->nullable();
            $table->string('telefone_fornecedor')->nullable();
            $table->string('email_fornecedor')->nullable();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('fornecedor');
    }
}
