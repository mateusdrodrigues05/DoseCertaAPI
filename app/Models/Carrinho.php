<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class Carrinho extends Model
{
    protected $fillable = ['user_id', 'total_price', 'pago'];

    public function linhas()
    {
        return $this->hasMany(LinhaCarrinho::class);
    }

    public function atualizarTotal()
    {
        $total = $this->linhas()->sum(DB::raw('quantidade * preco_unitario'));
        $this->update(['total_price' => $total]);
    }
}