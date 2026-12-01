<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CatSeveridad extends Model
{
    protected $table = 'cat_severidades';
    public $timestamps = false;
    protected $fillable = ['nombre'];
}
