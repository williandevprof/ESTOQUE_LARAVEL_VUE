<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Usuario extends Model
{
    use HasFactory;

    protected $table = 'usuario'; // Define o nome da tabela

    protected $primaryKey = 'idusuario'; // Define a chave primária

    protected $fillable = [
        'nome_usuario',
        'celular_usuario',
        'email_usuario',
        'tipo_usuario',
        'senha_usuario'
    ];
}
