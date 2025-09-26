<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Produto extends Model
{
    use HasFactory;

    protected $table = 'produto';

    protected $primaryKey = 'idproduto'; // Define a chave primária

    protected $fillable = [
        'nome_produto',
        'descricao_produto',
        'preco_venda',
        'estoque_minimo',
        'data_validade',
        'idcategoria_produto', // Certifique-se de incluir este campo
    ];
}
