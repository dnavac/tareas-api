<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Categorias extends Model
{
    protected $fillable = ['nombre'];


      // Relación con tareas (una categoría tiene muchas tareas)
    public function tareas()
    {
        return $this->hasMany('App\Models\Tareas', 'categoria_id');
    }
}
