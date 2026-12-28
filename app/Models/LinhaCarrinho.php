<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LinhaCarrinho extends Model
{
    protected $fillable = ['carrinho_id', 'prato_id', 'pack_id', 'quantidade', 'preco_unitario'];

    public function pratos()
    {
        return $this->hasMany(LinhaCarrinhoPrato::class);
    }
}
