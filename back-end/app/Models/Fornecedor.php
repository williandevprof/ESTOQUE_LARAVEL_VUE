<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Fornecedor extends Model
{
    use HasFactory;

    protected $table = 'fornecedor';
    protected $primaryKey = 'idfornecedor';

    protected $fillable = [
        'nome_fornecedor',
        'cnpj',
        'telefone_fornecedor',
        'email_fornecedor',
    ];

    public function produtos()
    {
        return $this->hasMany(ProdutoFornecedor::class, 'idfornecedor', 'idfornecedor');
    }
}
