<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Prato extends Model
{

    protected $fillable = ['nome', 'descricao', 'imagem', 'ativo'];


    protected $casts = ['ativo' => 'boolean'];

    protected $hidden = ['created_at', 'updated_at'];

    public function ingredientes()
    {
        return $this->belongsToMany(Ingrediente::class, 'ingrediente_prato');
    }
}
