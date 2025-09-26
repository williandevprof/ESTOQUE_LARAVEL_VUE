<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProdutoFornecedor extends Model
{
    use HasFactory;

    protected $table = 'produto_fornecedor';
    protected $primaryKey = 'idproduto_fornecedor';

    protected $fillable = [
        'idproduto',
        'idfornecedor',
        'preco_custo',
    ];

    public function fornecedor()
    {
        return $this->belongsTo(Fornecedor::class, 'idfornecedor', 'idfornecedor');
    }

    public function produto()
    {
        return $this->belongsTo(Produto::class, 'idproduto', 'idproduto');
    }
}
