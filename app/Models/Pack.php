<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pack extends Model
{

    protected $hidden = ['created_at', 'updated_at'];

    protected $fillable = ['nome', 'descricao', 'max_pratos', 'preco', 'ativo'];

    protected $casts = ['preco' => 'decimal:2', 'ativo' => 'boolean'];

}
