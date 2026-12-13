<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Ingrediente extends Model
{
    protected $fillable = ['nome'];

    protected $table = 'ingredientes';

    protected $hidden = ['pivot', 'created_at', 'updated_at'];

    public function pratos()
    {
        return $this->belongsToMany(Prato::class, 'ingrediente_prato');
    }
}
