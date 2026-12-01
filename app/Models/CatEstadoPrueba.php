<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CatEstadoPrueba extends Model
{
    protected $table = 'cat_estados_prueba';
    public $timestamps = false;
    protected $fillable = ['nombre'];
}

