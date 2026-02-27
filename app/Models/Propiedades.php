<?php

namespace App\Models;

use App\Models\Zona;
use Illuminate\Database\Eloquent\Model;

class Propiedades extends Model
{
    protected $fillable = ['direccion', 'precio_alquiler', 'habitaciones', 'zona_id'];

    public function zona(){
        return $this->belongsTo(Zona::class);
    }
}
