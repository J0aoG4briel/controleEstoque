<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Produto extends Model
{
    use HasFactory;

    protected $fillable = ['nome', 'quantidade', 'unidade', 'estoque_minimo', 'preco'];

    // Relacionamento com Clientes (um produto pode ter várias vendas para clientes)
    public function clientes()
    {
        return $this->hasMany(Cliente::class);
    }
}