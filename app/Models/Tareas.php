<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Categorias;

class Tareas extends Model
{
    use HasFactory;
    protected $fillable = ['nombre', 'precio','stock', 'categoria_id'];


    //Relación inversa con categorías
    public function categoria()
    {
        return $this->belongsTo(Categorias::class);
    }

}
