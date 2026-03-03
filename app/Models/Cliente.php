<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Cliente extends Model
{
    use HasFactory;

    // Proteção contra Mass Assignment: Apenas estes campos são permitidos no insert
    protected $fillable = [
        'nome',
        'email',
        'cpf',
        'telefone',
    ];

    // Define a relação: Um Cliente TEM MUITOS (hasMany) Produtos
    public function produtos()
    {
        return $this->hasMany(Produto::class);
    }
}
