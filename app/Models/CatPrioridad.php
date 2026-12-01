<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CatPrioridad extends Model
{
    protected $table = 'cat_prioridades';
    public $timestamps = false;
    protected $fillable = ['nombre'];
}
