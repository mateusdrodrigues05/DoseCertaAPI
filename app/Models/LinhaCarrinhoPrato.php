<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\{Carrinho, Prato};


class LinhaCarrinhoPrato extends Model
{

    public $timestamps = false;
    protected $fillable = ['linha_carrinho_id', 'prato_id', 'quantidade'];
}
