<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Estoque extends Model
{
    use HasFactory;

    protected $table = 'estoque';

    protected $primaryKey = 'idestoque';

    protected $fillable = ['idproduto_fornecedor', 'quantidade_estoque'];

    public function produtoFornecedor()
    {
        return $this->belongsTo(ProdutoFornecedor::class, 'idproduto_fornecedor', 'idproduto_fornecedor');
    }
}
