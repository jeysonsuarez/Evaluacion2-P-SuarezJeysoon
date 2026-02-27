<?php

namespace App\Models;

use App\Models\Propiedades;
use Illuminate\Database\Eloquent\Model;

class Zona extends Model
{
    protected $fillable = ['nombre'];

    public function propiedades(){
        return $this->hasMany(Propiedades::class);
    }
}
