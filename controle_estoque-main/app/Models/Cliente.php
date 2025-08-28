<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Cliente extends Model
{
    use HasFactory;

    protected $fillable = ['nome', 'cpf', 'produto_id', 'quantidade_vendida'];

    
    public function produto()
    {
        return $this->belongsTo(Produto::class);
    }
}