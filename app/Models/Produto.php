<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Produto extends Model
{
    use HasFactory;

    // Liberando os campos para Mass Assignment (incluindo o cliente_id)
    protected $fillable = ['cliente_id', 'nome', 'descricao', 'preco'];

    // Define a relação: Um Produto PERTENCE A (belongsTo) um Cliente
    public function cliente()
    {
        return $this->belongsTo(Cliente::class);
    }
}
